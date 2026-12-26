<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyProductionPlanRequest;
use App\Http\Requests\StoreProductionPlanRequest;
use App\Http\Requests\UpdateProductionPlanRequest;
use App\Models\Machine;
use App\Models\ProductionPlan;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class ProductionPlanController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('production_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = ProductionPlan::with(['machine'])->select(sprintf('%s.*', (new ProductionPlan)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');
            $table->addColumn('fp_total', '&nbsp;');
            $table->addColumn('ff_total', '&nbsp;');
            $table->addColumn('fpy_percentage', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate = 'production_plan_show';
                $editGate = 'production_plan_edit';
                $deleteGate = 'production_plan_delete';
                $crudRoutePart = 'production-plans';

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
            $table->editColumn('product_name', function ($row) {
                return $row->product_name ? $row->product_name : '';
            });
            $table->editColumn('quantity_plan', function ($row) {
                return $row->quantity_plan ? $row->quantity_plan : '';
            });
            $table->editColumn('quantity_expected', function ($row) {
                return $row->quantity_expected ? $row->quantity_expected : '';
            });
            $table->addColumn('machine_name', function ($row) {
                return $row->machine ? $row->machine->name : '';
            });
            $table->editColumn('fp_total', function ($row) {
                return $row->fp_total ? $row->fp_total : '';
            });
            $table->editColumn('ff_total', function ($row) {
                return $row->ff_total ? $row->ff_total : '';
            });
            $table->editColumn('fpy_percentage', function ($row) {
                $label = $row->fpy_percentage >= 98 ? 'success'
                    : (($row->fpy_percentage < 98 && $row->fpy_percentage >= 90)
                        ? 'warning' : 'danger');

                return $row->fpy_percentage ? '<span class="badge-' . $label . '">' . $row->fpy_percentage . '</span>' : '';
            });

            $table->rawColumns(['actions', 'machine', 'fpy_percentage', 'placeholder']);

            return $table->make(true);
        }

        $machines = Machine::get();

        return view('admin.productionPlans.index', compact('machines'));
    }

    public function create()
    {
        abort_if(Gate::denies('production_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.productionPlans.create', compact('machines'));
    }

    public function store(StoreProductionPlanRequest $request)
    {
        $productionPlan = ProductionPlan::create($request->all());

        return redirect()->route('admin.production-plans.index');
    }

    public function edit(ProductionPlan $productionPlan)
    {
        abort_if(Gate::denies('production_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $machines = Machine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.productionPlans.edit', compact('productionPlan', 'machines'));
    }

    public function update(UpdateProductionPlanRequest $request, ProductionPlan $productionPlan)
    {
        $productionPlan->update($request->all());

        return redirect()->route('admin.production-plans.index');
    }

    public function show(ProductionPlan $productionPlan)
    {
        abort_if(Gate::denies('production_plan_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $productionPlan->load('machine');

        return view('admin.productionPlans.show', compact('productionPlan'));
    }

    public function destroy(ProductionPlan $productionPlan)
    {
        abort_if(Gate::denies('production_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $productionPlan->delete();

        return back();
    }

    public function massDestroy(MassDestroyProductionPlanRequest $request)
    {
        $productionPlans = ProductionPlan::find(request('ids'));

        foreach ($productionPlans as $productionPlan) {
            $productionPlan->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
