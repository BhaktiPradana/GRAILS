<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyLlmResponseRequest;
use App\Http\Requests\StoreLlmResponseRequest;
use App\Http\Requests\UpdateLlmResponseRequest;
use App\Models\Failure;
use App\Models\LlmResponse;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class LlmResponsesController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('llm_response_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = LlmResponse::with(['failure'])->select(sprintf('%s.*', (new LlmResponse)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'llm_response_show';
                $editGate      = 'llm_response_edit';
                $deleteGate    = 'llm_response_delete';
                $crudRoutePart = 'llm-responses';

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
            $table->editColumn('responses', function ($row) {
                return $row->responses ? $row->responses : '';
            });
            $table->editColumn('additional_info', function ($row) {
                return $row->additional_info ? $row->additional_info : '';
            });
            $table->addColumn('failure_code', function ($row) {
                return $row->failure ? $row->failure->code : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'failure']);

            return $table->make(true);
        }

        $failures = Failure::get();

        return view('admin.llmResponses.index', compact('failures'));
    }

    public function create()
    {
        abort_if(Gate::denies('llm_response_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failures = Failure::pluck('code', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.llmResponses.create', compact('failures'));
    }

    public function store(StoreLlmResponseRequest $request)
    {
        $llmResponse = LlmResponse::create($request->all());

        return redirect()->route('admin.llm-responses.index');
    }

    public function edit(LlmResponse $llmResponse)
    {
        abort_if(Gate::denies('llm_response_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failures = Failure::pluck('code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $llmResponse->load('failure');

        return view('admin.llmResponses.edit', compact('failures', 'llmResponse'));
    }

    public function update(UpdateLlmResponseRequest $request, LlmResponse $llmResponse)
    {
        $llmResponse->update($request->all());

        return redirect()->route('admin.llm-responses.index');
    }

    public function show(LlmResponse $llmResponse)
    {
        abort_if(Gate::denies('llm_response_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $llmResponse->load('failure');

        return view('admin.llmResponses.show', compact('llmResponse'));
    }

    public function destroy(LlmResponse $llmResponse)
    {
        abort_if(Gate::denies('llm_response_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $llmResponse->delete();

        return back();
    }

    public function massDestroy(MassDestroyLlmResponseRequest $request)
    {
        $llmResponses = LlmResponse::find(request('ids'));

        foreach ($llmResponses as $llmResponse) {
            $llmResponse->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
