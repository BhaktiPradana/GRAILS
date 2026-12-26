<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroySolutionRequest;
use App\Http\Requests\StoreSolutionRequest;
use App\Http\Requests\UpdateSolutionRequest;
use App\Models\Failure;
use App\Models\Solution;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class SolutionController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('solution_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = Solution::with(['failure'])->select(sprintf('%s.*', (new Solution)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'solution_show';
                $editGate      = 'solution_edit';
                $deleteGate    = 'solution_delete';
                $crudRoutePart = 'solutions';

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
            $table->addColumn('failure_code', function ($row) {
                return $row->failure ? $row->failure->code : '';
            });

            $table->editColumn('reasoning', function ($row) {
                return $row->reasoning ? $row->reasoning : '';
            });
            $table->editColumn('solution', function ($row) {
                return $row->solution ? $row->solution : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'failure']);

            return $table->make(true);
        }

        $failures = Failure::get();

        return view('admin.solutions.index', compact('failures'));
    }

    public function create()
    {
        abort_if(Gate::denies('solution_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failures = Failure::pluck('code', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.solutions.create', compact('failures'));
    }

    public function store(StoreSolutionRequest $request)
    {
        $solution = Solution::create($request->all());

        return redirect()->route('admin.solutions.index');
    }

    public function edit(Solution $solution)
    {
        abort_if(Gate::denies('solution_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $failures = Failure::pluck('code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $solution->load('failure');

        return view('admin.solutions.edit', compact('failures', 'solution'));
    }

    public function update(UpdateSolutionRequest $request, Solution $solution)
    {
        $solution->update($request->all());

        return redirect()->route('admin.solutions.index');
    }

    public function show(Solution $solution)
    {
        abort_if(Gate::denies('solution_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $solution->load('failure');

        return view('admin.solutions.show', compact('solution'));
    }

    public function destroy(Solution $solution)
    {
        abort_if(Gate::denies('solution_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $solution->delete();

        return back();
    }

    public function massDestroy(MassDestroySolutionRequest $request)
    {
        $solutions = Solution::find(request('ids'));

        foreach ($solutions as $solution) {
            $solution->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
