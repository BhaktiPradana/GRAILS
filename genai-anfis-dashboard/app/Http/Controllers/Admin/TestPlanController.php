<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestPlanRequest;
use App\Http\Requests\StoreTestPlanRequest;
use App\Http\Requests\UpdateTestPlanRequest;
use App\Models\ProductionPlan;
use App\Models\TestPlan;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class TestPlanController extends Controller
{
    use CsvImportTrait;

    public function index(Request $request)
    {
        abort_if(Gate::denies('test_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = TestPlan::with(['production_plan'])->select(sprintf('%s.*', (new TestPlan)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'test_plan_show';
                $editGate      = 'test_plan_edit';
                $deleteGate    = 'test_plan_delete';
                $crudRoutePart = 'test-plans';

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
            $table->editColumn('name', function ($row) {
                return $row->name ? $row->name : '';
            });
            $table->editColumn('group', function ($row) {
                return $row->group ? $row->group : '';
            });
            $table->editColumn('version', function ($row) {
                return $row->version ? $row->version : '';
            });
            $table->addColumn('production_plan_product_name', function ($row) {
                return $row->production_plan ? $row->production_plan->product_name : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'production_plan']);

            return $table->make(true);
        }

        $production_plans = ProductionPlan::get();

        return view('admin.testPlans.index', compact('production_plans'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $production_plans = ProductionPlan::pluck('product_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testPlans.create', compact('production_plans'));
    }

    public function store(StoreTestPlanRequest $request)
    {
        $testPlan = TestPlan::create($request->all());

        return redirect()->route('admin.test-plans.index');
    }

    public function edit(TestPlan $testPlan)
    {
        abort_if(Gate::denies('test_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $production_plans = ProductionPlan::pluck('product_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testPlan->load('production_plan');

        return view('admin.testPlans.edit', compact('production_plans', 'testPlan'));
    }

    public function update(UpdateTestPlanRequest $request, TestPlan $testPlan)
    {
        $testPlan->update($request->all());

        return redirect()->route('admin.test-plans.index');
    }

    public function show(TestPlan $testPlan)
    {
        abort_if(Gate::denies('test_plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testPlan->load('production_plan');

        return view('admin.testPlans.show', compact('testPlan'));
    }

    public function destroy(TestPlan $testPlan)
    {
        abort_if(Gate::denies('test_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testPlan->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestPlanRequest $request)
    {
        $testPlans = TestPlan::find(request('ids'));

        foreach ($testPlans as $testPlan) {
            $testPlan->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
