"""Seed database with real manufacturing machines, failures, solutions, and BB Screw dataset from legacy GRAILS."""
from __future__ import annotations

import json
import shutil
from pathlib import Path

import pandas as pd

from app.config import UPLOAD_DIR, settings
from app.database import db_session, utc_now

SEED_MACHINES = [
    ("MCH-01", "BB Screwing", "Line 1 - Assembly", "Screwing Station", "operational"),
    ("MCH-02", "CSB TV Dispensing", "Line 1 - Dispensing", "Dispensing Station", "operational"),
    ("MCH-03", "CSB Dispensing", "Line 1 - Dispensing", "Dispensing Station", "operational"),
    ("MCH-04", "BB FCT 1", "Line 1 - Functional Test", "Functional Tester", "warning"),
    ("MCH-05", "MMB FCT Xavier 4", "Line 2 - Functional Test", "Robotic Tester", "warning"),
    ("MCH-06", "FIN2 BB Screwing", "Line 2 - Final Assembly", "Screwing Station", "operational"),
    ("MCH-07", "FIN1 CSB Dispensing", "Line 2 - Final Assembly", "Dispensing + AOI", "operational"),
    ("MCH-08", "MMB FCT Xavier 4 (Tester 4)", "Line 2 - Functional Test", "Robotic Tester", "operational"),
    ("MCH-09", "Labeling 1", "Line 3 - Packaging", "Labeling Printer", "operational"),
    ("MCH-10", "Labeling 2", "Line 3 - Packaging", "Labeling Printer", "operational"),
    ("MCH-11", "Cell 2 Run-in 1 Nest 1", "Cell 2 - Burn-in", "Run-in Chamber", "operational"),
    ("MCH-12", "Cell 2 Run-in 1 Nest 4", "Cell 2 - Burn-in", "Run-in Chamber", "operational"),
    ("MCH-13", "Cell 2 Run-in 3 Nest 9", "Cell 2 - Burn-in", "Run-in Chamber", "operational"),
    ("MCH-14", "CSB FCT 3", "Line 3 - Functional Test", "Functional Tester", "operational"),
    ("MCH-15", "BB FCT 1 Nest 1", "Line 1 - Functional Test", "Functional Tester", "operational"),
]

# (code, machine_code, severity, category, description, test_parameter, [(root_cause, solution, preventive, minutes)])
SEED_FAILURES = [
    (
        "ER001", "MCH-01", "high", "Torque",
        "Screwing Torque out of specification (limit 0.81 - 0.99 Nm)",
        "screwing_torque_1..7",
        [
            ("The screw torque does not comply with the limit due to spring contamination or wear",
             "1. Stop station safely. 2. Disassemble spindle spring housing. 3. Clean spring thoroughly and verify tension. 4. Run 3 verification cycles.",
             "Schedule weekly spring cleaning during preventive maintenance.", 15),
            ("Worn or damaged toolbit causing torque slip",
             "1. Lockout/Tagout spindle. 2. Replace worn toolbit with calibrated spare. 3. Re-verify torque with torque meter (0.81-0.99 Nm).",
             "Track toolbit cycle count and replace every 50,000 cycles.", 20),
        ],
    ),
    (
        "ER002", "MCH-01", "high", "Depth",
        "Screwing Depth out of specification (screw depth does not comply with limit)",
        "screwing_depth_1..7",
        [
            ("Debris accumulation on toolbit preventing full seating",
             "1. Pause screwing head. 2. Clean toolbit tip and vacuum screw socket. 3. Perform test run and check depth reading.",
             "Clean toolbit at shift handover.", 10),
            ("Z-axis height drift or mechanical misalignment",
             "1. Measure current Z1-Z7 heights. 2. Use Predictive Simulator (Inverse Mode) to compute optimal Z-axis offset. 3. Adjust Z-axis and validate depth.",
             "Calibrate Z-axis after every product changeover.", 25),
        ],
    ),
    (
        "ER003", "MCH-01", "medium", "Alignment",
        "Screwing Position Failure (X and Y coordinates do not match target hole)",
        "screwing_position_xy",
        [
            ("Contamination or misalignment in mouthpiece",
             "1. Inspect and clean mouthpiece. 2. Verify screw drops freely without tilting.",
             "Inspect mouthpiece daily for metal shavings.", 15),
            ("X and Y coordinate offset drifted from fixture reference",
             "1. Run teach-point verification on fixture. 2. Adjust X and Y offset values in controller. 3. Confirm alignment on golden sample.",
             "Check fixture clamping bolts weekly.", 20),
        ],
    ),
    (
        "ER004", "MCH-01", "medium", "Feeder",
        "Screw does not enter particle killer",
        "screw_feeder_sensor",
        [
            ("Screw does not come down from the feeder track",
             "1. Clean screw feeder rail and air blow nozzle. 2. Adjust feeder vibration/position alignment.",
             "Use clean, burr-free screw lots and clean feeder weekly.", 15),
            ("Screw stuck in the hole above the particle killer",
             "1. Clear jammed screw with non-magnetic tweezers. 2. Clean particle killer chamber. 3. Test 10 consecutive feed cycles.",
             "Inspect particle killer suction filter every shift.", 15),
        ],
    ),
    (
        "ER005", "MCH-02", "high", "Dispensing",
        "Insufficient dispensing volume on CSB TV Dispensing",
        "dispensing_volume_b",
        [
            ("Intermittent drive torque or wear on Component B dispensing motor",
             "1. Verify Component B tank pressure and line clogs. 2. Replace dispensing motor for Component B. 3. Purge line and run weight calibration test.",
             "Monitor dispensing motor current trend weekly.", 45),
        ],
    ),
    (
        "ER006", "MCH-03", "high", "Pressure Sensor",
        "In TV version point 4, DB Tronic always fails due to pre-pressure error",
        "pre_pressure_p4",
        [
            ("Pressure sensor cable is damaged/fatigued, causing intermittent signal drop at point 4 arm position",
             "1. Temporarily stabilize by re-routing/moving sensor cable away from bend point. 2. Schedule permanent replacement of pressure sensor cable harness.",
             "Inspect cable carrier drag chain every month.", 20),
        ],
    ),
    (
        "ER007", "MCH-04", "medium", "Electrical / Adapter",
        "Meas U3V3 error on Adapter 1",
        "U3V3_adapter_1",
        [
            ("Mechanical contact pin sticking or incomplete adapter engagement",
             "1. Open IO Viewer on tester PC. 2. Trigger mechanical movement manually to exercise adapter actuation. 3. Verify 3.3V rail stability.",
             "Inspect and clean pogo pins during weekly PM.", 15),
        ],
    ),
    (
        "ER008", "MCH-05", "high", "Robotics",
        "Error busy timeout frequently after robot picks up and places new part",
        "robot_busy_timeout",
        [
            ("Tester handshake or pneumatic adapter closure pressure insufficient",
             "1. Check robot-to-tester I/O handshake signals. 2. Verify adapter closure pressure and adjust regulator if below spec.",
             "Verify pneumatic supply pressure daily.", 20),
        ],
    ),
    (
        "ER009", "MCH-06", "medium", "Sensor",
        "Unstable detection of ventilator connector sensor",
        "vent_connector_sensor",
        [
            ("Optical/proximity sensor drifted out of optimal sensing zone",
             "1. Clean sensor lens. 2. Re-optimize alignment and sensitivity threshold of ventilator connector sensor. 3. Verify stable detection over 20 cycles.",
             "Verify sensor bracket tightness during PM.", 15),
        ],
    ),
    (
        "ER010", "MCH-07", "high", "AOI / Dispensing",
        "Massive failed in AOI due to area2 result is above max limit",
        "aoi_area2",
        [
            ("Dispensing nozzle Z-height too low causing excessive spread in Area 2",
             "1. Adjust nozzle Z-axis in upward position in small increments. 2. Run test board through AOI and verify Area 2 within spec.",
             "Verify nozzle height gauge after every nozzle change.", 20),
        ],
    ),
    (
        "ER011", "MCH-08", "high", "Robotics",
        "Robot stops due to busy timeout frequently on Tester 4",
        "tester4_busy_timeout",
        [
            ("Adaptor closed pressure out of optimal range causing slow interlock feedback",
             "1. Engineer adjusts pneumatic pressure for adaptor closed cylinder. 2. Confirm sensor reed switch triggers promptly.",
             "Log pneumatic pressure readings per shift.", 20),
        ],
    ),
    (
        "ER012", "MCH-09", "medium", "Labeling",
        "Printing not centered on paper on -X position",
        "label_x_offset",
        [
            ("Label roll slippage or dirty feed rollers causing lateral drift",
             "1. Clean all feed and platen rollers with IPA. 2. Empty and reload label roll ensuring tight guide alignment. 3. Re-calibrate label sensor and X-offset.",
             "Clean printer rollers every roll change.", 15),
        ],
    ),
    (
        "ER013", "MCH-10", "low", "Labeling / Vision",
        "The L64 Character is faulty during test run despite appearing good visually",
        "label_ocr_l64",
        [
            ("Minor smudge or low contrast on white label area affecting OCR camera",
             "1. Clean white label surface / thermal printhead. 2. Reprint label and verify OCR pass.",
             "Clean thermal printhead every 2 rolls.", 10),
        ],
    ),
    (
        "ER014", "MCH-11", "medium", "Network / Power",
        "Issue arises with PING to DUT during Run-in",
        "dut_ping_check",
        [
            ("DUT or chamber power rail requires thermal stabilization / reset cycle",
             "1. Restart the power supply up to 4 times while monitoring chamber heating until temperature reaches required threshold (>59°C). 2. Re-test DUT ping.",
             "Verify chamber heater ramp profile before starting run-in batch.", 25),
        ],
    ),
    (
        "ER015", "MCH-12", "high", "Power Supply",
        "Power supply error in Run-in Nest 4",
        "psu_status_nest4",
        [
            ("Transient power supply protection trip",
             "1. Perform controlled power supply restart (up to 4 cycles). 2. Verify stable voltage/current output and clear alarm.",
             "Inspect PSU cooling fan and AC input terminal tightness.", 15),
        ],
    ),
    (
        "ER016", "MCH-13", "medium", "Safety Sensor",
        "The sensor for the door closure is flickering",
        "door_interlock_sensor",
        [
            ("Faulty magnetic/interlock door sensor contact",
             "1. Stop run-in nest safely. 2. Replace the door closure sensor. 3. Verify solid closed-door interlock signal.",
             "Keep spare door sensors in local maintenance crib.", 20),
        ],
    ),
    (
        "ER017", "MCH-14", "high", "Thermal",
        "MBF Test (AM, AM1, SNR) failure due to overheating",
        "mbf_am_snr_temp",
        [
            ("Engine tower temperature elevated to 35.1°C causing RF/audio SNR degradation",
             "1. Shut down machine for ~10 minutes to cool down. 2. Restart and monitor until tower temperature drops to ~33°C. 3. Check cabinet air filter and cooling fans.",
             "Clean cabinet cooling filters weekly and monitor ambient room temp.", 20),
        ],
    ),
    (
        "ER018", "MCH-15", "medium", "Communication",
        "Call Ethernet RTH80 communication failure",
        "ethernet_rth80",
        [
            ("Oxidized contact pins or loose Ethernet connector seating",
             "1. Clean interface pins with contact cleaner. 2. Unplug and firmly re-seat Ethernet connection. 3. Verify RTH80 link LED and run communication check.",
             "Use strain-relief clips on Ethernet cables.", 10),
        ],
    ),
]


def seed_database() -> dict[str, int]:
    """Idempotently seed machines, failures, solutions, and default BB Screw dataset."""
    now = utc_now()
    stats = {"machines": 0, "failures": 0, "solutions": 0, "datasets": 0}

    with db_session() as conn:
        existing_machines = conn.execute("SELECT COUNT(*) FROM machines").fetchone()[0]
        if existing_machines == 0:
            code_to_id: dict[str, int] = {}
            for code, name, line, mtype, status in SEED_MACHINES:
                cur = conn.execute(
                    """
                    INSERT INTO machines (code, name, line, machine_type, status, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                    """,
                    (code, name, line, mtype, status, now, now),
                )
                code_to_id[code] = cur.lastrowid
                stats["machines"] += 1

            for fcode, mcode, sev, cat, desc, param, sols in SEED_FAILURES:
                cur = conn.execute(
                    """
                    INSERT INTO failures (code, machine_id, severity, category, failure_description, test_parameter, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    """,
                    (fcode, code_to_id[mcode], sev, cat, desc, param, now, now),
                )
                fid = cur.lastrowid
                stats["failures"] += 1
                for rc, steps, prev, mins in sols:
                    conn.execute(
                        """
                        INSERT INTO solutions (failure_id, root_cause, solution_steps, preventive_action, estimated_minutes, verified_count, created_at, updated_at)
                        VALUES (?, ?, ?, ?, ?, 1, ?, ?)
                        """,
                        (fid, rc, steps, prev, mins, now, now),
                    )
                    stats["solutions"] += 1

        existing_ds = conn.execute("SELECT COUNT(*) FROM datasets").fetchone()[0]
        if existing_ds == 0 and settings.default_dataset_csv.exists():
            dest = UPLOAD_DIR / "bb_screw_dataset.csv"
            shutil.copyfile(settings.default_dataset_csv, dest)
            df = pd.read_csv(dest).dropna(axis=1, how="all").dropna(how="all")
            cols = [c.strip() for c in df.columns]
            df.columns = cols
            df.to_csv(dest, index=False)

            input_cols = [c for c in cols if c.startswith("Z")]
            output_cols = [c for c in cols if c.startswith("screwingtorque") or c.startswith("screwingdepth")]
            m_row = conn.execute("SELECT id FROM machines WHERE code='MCH-01'").fetchone()
            machine_id = m_row["id"] if m_row else None

            conn.execute(
                """
                INSERT INTO datasets (name, machine_id, filename, columns_json, input_columns_json, output_columns_json, row_count, metrics_json, is_trained, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, '{}', 0, ?, ?)
                """,
                (
                    "BB Screwing Z-Axis vs Torque & Depth",
                    machine_id,
                    dest.name,
                    json.dumps(cols),
                    json.dumps(input_cols),
                    json.dumps(output_cols),
                    len(df),
                    now,
                    now,
                ),
            )
            stats["datasets"] += 1

    return stats
