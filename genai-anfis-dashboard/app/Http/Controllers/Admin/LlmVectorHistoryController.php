<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyLlmVectorHistoryRequest;
use App\Http\Requests\StoreLlmVectorHistoryRequest;
use App\Http\Requests\UpdateLlmVectorHistoryRequest;
use App\Models\LlmVectorHistory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class LlmVectorHistoryController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('llm_vector_history_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = LlmVectorHistory::query()->select(sprintf('%s.*', (new LlmVectorHistory)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'llm_vector_history_show';
                $editGate      = 'llm_vector_history_edit';
                $deleteGate    = 'llm_vector_history_delete';
                $crudRoutePart = 'llm-vector-histories';

                return view('partials.datatablesActions', compact(
                    'viewGate',
                    'editGate',
                    'deleteGate',
                    'crudRoutePart',
                    'row'
                ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('vector_data', function ($row) {
                return $row->vector_data ? $row->vector_data : '';
            });
            $table->editColumn('request_type', function ($row) {
                return $row->request_type ? $row->request_type : '';
            });

            $table->rawColumns(['actions', 'placeholder']);

            return $table->make(true);
        }

        return view('admin.llmVectorHistories.index');
    }

    public function create()
    {
        abort_if(Gate::denies('llm_vector_history_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.llmVectorHistories.create');
    }

    public function store(StoreLlmVectorHistoryRequest $request)
    {
        $llmVectorHistory = LlmVectorHistory::create($request->all());

        return redirect()->route('admin.llm-vector-histories.index');
    }

    public function edit(LlmVectorHistory $llmVectorHistory)
    {
        abort_if(Gate::denies('llm_vector_history_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.llmVectorHistories.edit', compact('llmVectorHistory'));
    }

    public function update(UpdateLlmVectorHistoryRequest $request, LlmVectorHistory $llmVectorHistory)
    {
        $llmVectorHistory->update($request->all());

        return redirect()->route('admin.llm-vector-histories.index');
    }

    public function show(LlmVectorHistory $llmVectorHistory)
    {
        abort_if(Gate::denies('llm_vector_history_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.llmVectorHistories.show', compact('llmVectorHistory'));
    }

    public function destroy(LlmVectorHistory $llmVectorHistory)
    {
        abort_if(Gate::denies('llm_vector_history_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $llmVectorHistory->delete();

        return back();
    }

    public function massDestroy(MassDestroyLlmVectorHistoryRequest $request)
    {
        $llmVectorHistories = LlmVectorHistory::find(request('ids'));

        foreach ($llmVectorHistories as $llmVectorHistory) {
            $llmVectorHistory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
