@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.productionPlan.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.production-plans.update", [$productionPlan->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="product_name">{{ trans('cruds.productionPlan.fields.product_name') }}</label>
                <input class="form-control {{ $errors->has('product_name') ? 'is-invalid' : '' }}" type="text" name="product_name" id="product_name" value="{{ old('product_name', $productionPlan->product_name) }}" required>
                @if($errors->has('product_name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('product_name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.productionPlan.fields.product_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity_plan">{{ trans('cruds.productionPlan.fields.quantity_plan') }}</label>
                <input class="form-control {{ $errors->has('quantity_plan') ? 'is-invalid' : '' }}" type="text" name="quantity_plan" id="quantity_plan" value="{{ old('quantity_plan', $productionPlan->quantity_plan) }}">
                @if($errors->has('quantity_plan'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity_plan') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.productionPlan.fields.quantity_plan_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity_expected">{{ trans('cruds.productionPlan.fields.quantity_expected') }}</label>
                <input class="form-control {{ $errors->has('quantity_expected') ? 'is-invalid' : '' }}" type="text" name="quantity_expected" id="quantity_expected" value="{{ old('quantity_expected', $productionPlan->quantity_expected) }}">
                @if($errors->has('quantity_expected'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity_expected') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.productionPlan.fields.quantity_expected_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="machine_id">{{ trans('cruds.failure.fields.machine') }}</label>
                <select class="form-control select2 {{ $errors->has('machine') ? 'is-invalid' : '' }}" name="machine_id" id="machine_id" required>
                    @foreach($machines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('machine_id') ? old('machine_id') : $failure->machine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('machine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('machine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.failure.fields.machine_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
