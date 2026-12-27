const state = {
  machines: [],
  issues: [],
  datasets: [],
  activeDataset: null,
  predictMode: "forward",
  lastPrediction: null,
  activeModal: null,
  charts: {},
};

const $ = (sel) => document.querySelector(sel);
const $$ = (sel) => Array.from(document.querySelectorAll(sel));

function refreshIcons() {
  if (window.lucide) window.lucide.createIcons();
}

function showToast(msg) {
  const t = $("#toast");
  t.textContent = msg;
  t.classList.add("show");
  setTimeout(() => t.classList.remove("show"), 3200);
}

function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;");
}

function renderMarkdownLite(text) {
  let html = escapeHtml(text);
  html = html.replace(/```[\w]*\n([\s\S]*?)```/g, "<pre><code>$1</code></pre>");
  html = html.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
  html = html.replace(/`([^`]+)`/g, "<code>$1</code>");
  html = html.replace(/^#### (.+)$/gm, "<h4>$1</h4>");
  html = html.replace(/^### (.+)$/gm, "<h3>$1</h3>");
  html = html.replace(/^> (.+)$/gm, "<blockquote>$1</blockquote>");
  html = html.replace(/\n/g, "<br/>");
  return html;
}

function categoryIconName(cat) {
  const c = (cat || "").toLowerCase();
  if (c.includes("torque") || c.includes("depth") || c.includes("align")) return "wrench";
  if (c.includes("robot")) return "bot";
  if (c.includes("dispens") || c.includes("aoi")) return "droplets";
  if (c.includes("sensor") || c.includes("pressure") || c.includes("safety")) return "radar";
  if (c.includes("thermal")) return "thermometer";
  if (c.includes("label")) return "printer";
  if (c.includes("power") || c.includes("electr")) return "zap";
  if (c.includes("comm") || c.includes("net")) return "wifi";
  return "cpu";
}

window.switchTab = function (tabId) {
  $$(".nav-link").forEach((b) => b.classList.toggle("active", b.dataset.tab === tabId));
  $$(".tab-panel").forEach((p) => p.classList.toggle("active", p.id === `tab-${tabId}`));
  if (tabId === "copilot") loadIssueBoard();
  if (tabId === "dashboard") loadDashboard();
  if (tabId === "knowledge") { loadFailures(); loadDocs(); }
  if (tabId === "predictor") loadDatasets();
  refreshIcons();
};

$$(".nav-link").forEach((btn) => btn.addEventListener("click", () => switchTab(btn.dataset.tab)));

async function loadMachines() {
  const res = await fetch("/api/machines");
  state.machines = await res.json();
  const opts = state.machines
    .map((m) => `<option value="${m.id}">[${escapeHtml(m.code)}] ${escapeHtml(m.name)}</option>`)
    .join("");
  $("#issue-filter-machine").innerHTML = `<option value="">All Machines</option>${opts}`;
  $("#failure-machine-select").innerHTML = opts;
  $("#doc-machine-select").innerHTML = `<option value="">All Machines</option>${opts}`;
}

async function loadHeroStats() {
  try {
    const res = await fetch("/api/dashboard/stats");
    const data = await res.json();
    $("#hero-machines").textContent = data.kpis.machines;
    $("#hero-failures").textContent = data.kpis.failures;
    $("#hero-solutions").textContent = data.kpis.solutions;
  } catch {}
}

async function loadIssueBoard() {
  const machineId = $("#issue-filter-machine").value;
  const q = $("#issue-filter-search").value.trim();
  const sev = $("#issue-filter-severity").value;

  const params = new URLSearchParams();
  if (machineId) params.set("machine_id", machineId);
  if (q) params.set("q", q);

  const res = await fetch(`/api/failures?${params.toString()}`);
  let rows = await res.json();
  if (sev) rows = rows.filter((r) => r.severity === sev);
  state.issues = rows;

  const grid = $("#issue-cards-grid");
  if (!rows.length) {
    grid.innerHTML = `<div class="empty-state">No issues match the current filter.</div>`;
    return;
  }

  grid.innerHTML = rows
    .map((f) => {
      const icon = categoryIconName(f.category);
      return `
      <article class="issue-card sev-${escapeHtml(f.severity)}" onclick="openIssueModal(${f.id})">
        <div class="issue-card-top">
          <div class="issue-machine-tag">
            <span class="issue-cat-icon"><i data-lucide="${icon}"></i></span>
            <span>${escapeHtml(f.code)} · ${escapeHtml(f.machine_name)}</span>
          </div>
          <span class="badge badge-${escapeHtml(f.severity)}">${escapeHtml(f.severity)}</span>
        </div>
        <h4>${escapeHtml(f.failure_description)}</h4>
        <div class="issue-meta-line">
          <span>${escapeHtml(f.category)}</span>
          ${f.test_parameter ? `<span class="param-chip">${escapeHtml(f.test_parameter)}</span>` : ""}
        </div>
        <div class="issue-card-foot">
          <span>${(f.solutions || []).length} verified solution(s)</span>
          <span class="issue-cta">View Resolution <i data-lucide="arrow-right"></i></span>
        </div>
      </article>`;
    })
    .join("");
  refreshIcons();
}

function renderModalTimeline() {
  const m = state.activeModal;
  if (!m) return;
  const pills = [];
  for (let i = 1; i < m.attempt; i++) {
    pills.push(`<span class="step-pill failed">Attempt #${i}: Persisted</span>`);
  }
  pills.push(`<span class="step-pill current">Attempt #${m.attempt}: Active Resolution</span>`);
  $("#modal-timeline").innerHTML = pills.join("");
}

window.openIssueModal = async function (failureId) {
  let issue = state.issues.find((x) => x.id === failureId);
  if (!issue) {
    const res = await fetch("/api/failures");
    state.issues = await res.json();
    issue = state.issues.find((x) => x.id === failureId);
  }
  state.activeModal = {
    failureId,
    incidentId: null,
    attempt: 1,
    triedSteps: [],
    solutionId: null,
    currentResponse: "",
  };

  $("#modal-code").textContent = issue ? issue.code : `#${failureId}`;
  $("#modal-code").className = `badge badge-${issue ? issue.severity : "medium"}`;
  $("#modal-machine").innerHTML = `<i data-lucide="cpu"></i> ${escapeHtml(issue ? issue.machine_name : "Machine")}`;
  $("#modal-title").textContent = issue ? issue.failure_description : "Loading fault details...";
  $("#solution-modal").classList.add("open");
  refreshIcons();
  await fetchResolutionStep();
};

async function fetchResolutionStep() {
  const m = state.activeModal;
  if (!m) return;
  $("#modal-attempt").innerHTML = `<i data-lucide="layers"></i> Attempt #${m.attempt}`;
  renderModalTimeline();
  refreshIcons();
  $("#modal-body").innerHTML = `<div class="empty-state">Generating corrective action #${m.attempt}...</div>`;
  $("#btn-still-failing").disabled = true;
  $("#btn-mark-resolved").disabled = true;

  try {
    const res = await fetch(`/api/issues/${m.failureId}/resolve-step`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        attempt: m.attempt,
        tried_steps: m.triedSteps,
        incident_id: m.incidentId,
      }),
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.detail || "Failed to generate resolution");

    m.incidentId = data.incident_id;
    m.solutionId = data.solution_id;
    m.currentResponse = data.response;

    $("#modal-body").innerHTML = renderMarkdownLite(data.response);
    $("#modal-meta").textContent = `Incident ${data.incident_id} · ${data.latency_ms} ms`;
  } catch (err) {
    $("#modal-body").innerHTML = `<span style="color:#dc2626">Error: ${escapeHtml(err.message)}</span>`;
  } finally {
    $("#btn-still-failing").disabled = false;
    $("#btn-mark-resolved").disabled = false;
  }
}

$("#btn-still-failing").addEventListener("click", async () => {
  const m = state.activeModal;
  if (!m) return;
  if (m.currentResponse) m.triedSteps.push(m.currentResponse);
  m.attempt += 1;
  await fetchResolutionStep();
});

$("#btn-mark-resolved").addEventListener("click", async () => {
  const m = state.activeModal;
  if (!m) return;
  await fetch(`/api/issues/${m.failureId}/mark-resolved`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      incident_id: m.incidentId,
      attempt: m.attempt,
      solution_id: m.solutionId,
    }),
  });
  $("#solution-modal").classList.remove("open");
  showToast(`Incident resolved on Attempt #${m.attempt}.`);
  loadHeroStats();
});

$("#modal-close").addEventListener("click", () => $("#solution-modal").classList.remove("open"));
$("#solution-modal").addEventListener("click", (e) => {
  if (e.target.id === "solution-modal") $("#solution-modal").classList.remove("open");
});

$("#issue-filter-machine").addEventListener("change", loadIssueBoard);
$("#issue-filter-severity").addEventListener("change", loadIssueBoard);
$("#issue-filter-search").addEventListener("input", loadIssueBoard);

async function loadDashboard() {
  const res = await fetch("/api/dashboard/stats");
  const data = await res.json();
  $("#kpi-machines").textContent = data.kpis.machines;
  $("#kpi-failures").textContent = data.kpis.failures;
  $("#kpi-solutions").textContent = data.kpis.solutions;
  $("#kpi-chunks").textContent = data.kpis.rag_chunks;
  $("#kpi-sessions").textContent = data.kpis.troubleshoot_sessions;

  const tbody = $("#recent-logs-body");
  tbody.innerHTML = data.recent_logs.length
    ? data.recent_logs
        .map(
          (l) => `<tr>
            <td>${escapeHtml(l.created_at)}</td>
            <td><strong>${escapeHtml(l.machine_name)}</strong></td>
            <td>${escapeHtml(l.query)}</td>
            <td>${l.latency_ms} ms</td>
            <td>${l.helpful === 1 ? '<span class="badge badge-low">Resolved</span>' : '<span class="badge badge-medium">Logged</span>'}</td>
          </tr>`
        )
        .join("")
    : `<tr><td colspan="5" class="muted">No troubleshooting sessions recorded yet.</td></tr>`;

  if (window.Chart) {
    if (state.charts.machine) state.charts.machine.destroy();
    state.charts.machine = new Chart($("#machineChart"), {
      type: "bar",
      data: {
        labels: data.failures_by_machine.map((m) => m.name),
        datasets: [{
          label: "Failure Modes",
          data: data.failures_by_machine.map((m) => m.failure_count),
          backgroundColor: "#0284c7",
          borderRadius: 8,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { ticks: { color: "#475569" } }, y: { ticks: { color: "#475569", stepSize: 1 } } },
      },
    });

    if (state.charts.severity) state.charts.severity.destroy();
    state.charts.severity = new Chart($("#severityChart"), {
      type: "doughnut",
      data: {
        labels: data.failures_by_severity.map((s) => s.severity.toUpperCase()),
        datasets: [{ data: data.failures_by_severity.map((s) => s.count), backgroundColor: ["#ef4444", "#f59e0b", "#10b981"] }],
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: "bottom" } } },
    });
  }
}
$("#btn-refresh-dashboard").addEventListener("click", loadDashboard);

async function loadFailures(q = "") {
  const url = q ? `/api/failures?q=${encodeURIComponent(q)}` : "/api/failures";
  const res = await fetch(url);
  const rows = await res.json();
  $("#failure-count").textContent = rows.length;
  $("#failures-table-body").innerHTML = rows
    .map((f) => {
      const sols = (f.solutions || [])
        .map((s) => `<div><strong>Cause:</strong> ${escapeHtml(s.root_cause || "-")}<br/><strong>Fix:</strong> ${escapeHtml(s.solution_steps)}</div>`)
        .join("<hr style='border-color:#e2e8f0;margin:6px 0'/>");
      return `<tr>
        <td><strong>${escapeHtml(f.code)}</strong></td>
        <td>${escapeHtml(f.machine_name)}</td>
        <td><span class="badge badge-${escapeHtml(f.severity)}">${escapeHtml(f.severity)}</span></td>
        <td>${escapeHtml(f.failure_description)}</td>
        <td>${sols || "<em>No solution recorded</em>"}</td>
        <td><button class="btn btn-outline btn-sm" onclick="openIssueModal(${f.id})"><i data-lucide="sparkles"></i> Resolve</button></td>
      </tr>`;
    })
    .join("");
  refreshIcons();
}

$("#kb-search").addEventListener("input", (e) => loadFailures(e.target.value));

$("#failure-form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = Object.fromEntries(fd.entries());
  payload.machine_id = Number(payload.machine_id);
  const res = await fetch("/api/failures", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(payload),
  });
  if (res.ok) {
    e.target.reset();
    showToast("Failure & solution saved and indexed.");
    loadFailures();
    loadHeroStats();
  } else {
    const err = await res.json();
    showToast(`Error: ${err.detail}`);
  }
});

async function loadDocs() {
  const res = await fetch("/api/knowledge");
  const docs = await res.json();
  $("#docs-list").innerHTML = docs.length
    ? docs.map((d) => `<div><strong>${escapeHtml(d.title)}</strong> (${escapeHtml(d.filename)}) · ${d.char_length} chars</div>`).join("")
    : `<div>No SOP documents uploaded yet.</div>`;
}

$("#doc-upload-form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  if (!fd.get("machine_id")) fd.delete("machine_id");
  const res = await fetch("/api/knowledge/upload", { method: "POST", body: fd });
  if (res.ok) {
    e.target.reset();
    showToast("Document uploaded and indexed.");
    loadDocs();
  } else {
    const err = await res.json();
    showToast(`Upload failed: ${err.detail}`);
  }
});

async function loadDatasets() {
  const res = await fetch("/api/datasets");
  state.datasets = await res.json();
  const sel = $("#dataset-select");
  sel.innerHTML = state.datasets
    .map((d) => `<option value="${d.id}">${escapeHtml(d.name)} (${d.row_count} rows)</option>`)
    .join("");
  if (state.datasets.length) selectDataset(state.datasets[0].id);
}

function selectDataset(id) {
  const ds = state.datasets.find((d) => d.id === Number(id));
  state.activeDataset = ds;
  if (!ds) return;
  const m = ds.metrics || {};
  $("#m-status").textContent = ds.is_trained ? "ANFIS Ready" : "Not Trained";
  $("#m-fr2").textContent = m.forward_r2 ?? "—";
  $("#m-frmse").textContent = m.forward_rmse ?? "—";
  $("#m-ir2").textContent = m.inverse_r2 ?? "—";
  $("#m-rows").textContent = m.n_rules ? `${m.n_rules} Rules / ${ds.row_count}` : ds.row_count;
  renderPredictorInputs();
}

function renderPredictorInputs() {
  const ds = state.activeDataset;
  const box = $("#predictor-inputs");
  if (!ds) return;
  const cols = state.predictMode === "forward" ? ds.input_columns : ds.output_columns;
  const stats = (ds.metrics && ds.metrics.feature_stats) || {};
  box.innerHTML = cols
    .map((col) => {
      const s = stats[col] || { min: 0, max: 100, mean: 50 };
      const step = s.max - s.min < 2 ? 0.01 : 0.1;
      return `<div class="slider-box">
        <label><span>${escapeHtml(col)}</span><strong id="val-${escapeHtml(col)}">${s.mean}</strong></label>
        <input type="range" data-col="${escapeHtml(col)}" min="${s.min}" max="${s.max}" step="${step}" value="${s.mean}"
          oninput="document.getElementById('val-${escapeHtml(col)}').textContent = this.value" />
      </div>`;
    })
    .join("");
}

$("#dataset-select").addEventListener("change", (e) => selectDataset(e.target.value));
$$(".seg-btn").forEach((b) =>
  b.addEventListener("click", () => {
    $$(".seg-btn").forEach((x) => x.classList.remove("active"));
    b.classList.add("active");
    state.predictMode = b.dataset.mode;
    renderPredictorInputs();
  })
);

$("#btn-train-model").addEventListener("click", async () => {
  if (!state.activeDataset) return;
  $("#btn-train-model").disabled = true;
  try {
    const res = await fetch(`/api/datasets/${state.activeDataset.id}/train`, { method: "POST" });
    if (!res.ok) throw new Error((await res.json()).detail);
    showToast("5-Layer Takagi-Sugeno ANFIS trained successfully.");
    await loadDatasets();
  } catch (err) {
    showToast(`Training failed: ${err.message}`);
  } finally {
    $("#btn-train-model").disabled = false;
  }
});

$("#btn-run-predict").addEventListener("click", async () => {
  if (!state.activeDataset) return;
  const values = {};
  $$("#predictor-inputs input[type='range']").forEach((inp) => {
    values[inp.dataset.col] = Number(inp.value);
  });
  const endpoint = state.predictMode === "forward" ? "forward" : "inverse";
  const res = await fetch(`/api/datasets/${state.activeDataset.id}/predict/${endpoint}`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ values }),
  });
  const data = await res.json();
  if (!res.ok) return showToast(`Inference failed: ${data.detail}`);
  state.lastPrediction = data;
  $("#btn-ask-ai-predict").disabled = false;

  const map = data.predictions || data.recommended_inputs || {};
  const specs = data.specs || {};
  const alerts = data.anomalies || [];
  const anomalyMap = new Map(alerts.map((a) => [a.parameter, a]));

  const banner = $("#anfis-spec-alert");
  banner.style.display = "flex";
  if (alerts.length > 0) {
    const primaryFailId = alerts[0].failure_id || 1;
    const primaryCode = alerts[0].error_code || "ER001";
    banner.className = "spec-alert-banner danger";
    banner.innerHTML = `
      <div>
        <strong>OUT-OF-SPEC ALERT DETECTED (${alerts.length} parameter(s) outside tolerance)</strong>
        <div class="spec-alert-list">
          ${alerts.map((a) => `<span class="spec-chip">${escapeHtml(a.message)}</span>`).join("")}
        </div>
      </div>
      <button class="btn btn-amber btn-sm" onclick="openIssueModal(${primaryFailId})">
        <i data-lucide="sparkles"></i><span>Resolve ${escapeHtml(primaryCode)}</span>
      </button>
    `;
    showToast(`OUT-OF-SPEC ALERT: ${alerts.length} parameter(s) out of tolerance.`);
  } else {
    banner.className = "spec-alert-banner ok";
    banner.innerHTML = `
      <div><strong>ALL PARAMETERS IN SPEC</strong> — All 5-Layer Takagi-Sugeno ANFIS predictions are within machine specification limits.</div>
    `;
  }

  $("#predictor-output").innerHTML = Object.entries(map)
    .map(([k, v]) => {
      const a = anomalyMap.get(k);
      const sp = specs[k];
      const specLabel = sp ? `Spec: ${sp.min} – ${sp.max} ${sp.unit || ""}` : "";
      return `<div class="pred-cell ${a ? "anomaly" : ""}">
        <span>${escapeHtml(k)} ${a ? `(${escapeHtml(a.direction)} ALERT)` : "IN SPEC"}</span>
        <strong>${v} ${sp?.unit ? escapeHtml(sp.unit) : ""}</strong>
        <div class="pred-spec">${escapeHtml(specLabel)}</div>
      </div>`;
    })
    .join("");
  refreshIcons();
});

$("#btn-ask-ai-predict").addEventListener("click", () => {
  if (!state.lastPrediction) return;
  const anomalies = state.lastPrediction.anomalies || [];
  const targetId = anomalies.some((a) => a.parameter.includes("depth")) ? 2 : 1;
  openIssueModal(targetId);
});

(async function init() {
  refreshIcons();
  await loadMachines();
  await loadHeroStats();
  await loadIssueBoard();
})();
