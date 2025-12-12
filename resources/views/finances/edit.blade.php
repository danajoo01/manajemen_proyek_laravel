@extends('layouts.app')

@section('title', 'Edit Finance Record')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-edit"></i> Edit Finance Record</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('finances.update', $finance) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror"
                                    id="type" name="type" required {{ !Auth::user()->hasRole('super_admin') ? 'disabled' : '' }}>
                                <option value="">Select Type</option>
                                <option value="income" {{ old('type', $finance->type) === 'income' ? 'selected' : '' }}>Income</option>
                                <option value="expense" {{ old('type', $finance->type) === 'expense' ? 'selected' : '' }}>Expense</option>
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(!Auth::user()->hasRole('super_admin'))
                            <small class="form-text text-muted">Type can only be changed by Super Admin</small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror"
                                   id="description" name="description" value="{{ old('description', $finance->description) }}" placeholder="Enter description" required>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                       id="amount" name="amount" value="{{ old('amount', $finance->amount) }}" placeholder="0.00" step="0.01" required>
                            </div>
                            @error('amount')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="order_id" class="form-label">Related Order (Optional)</label>
                            <select class="form-select @error('order_id') is-invalid @enderror"
                                    id="order_id" name="order_id">
                                <option value="">Select Order</option>
                                @foreach($orders as $order)
                                <option value="{{ $order->id }}" {{ old('order_id', $finance->order_id) == $order->id ? 'selected' : '' }}>
                                    #{{ $order->order_number }} - {{ $order->customer->name ?? 'N/A' }}
                                </option>
                                @endforeach
                            </select>
                            @error('order_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                   id="date" name="date" value="{{ old('date', $finance->date->format('Y-m-d')) }}" required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3" placeholder="Add any notes">{{ old('notes', $finance->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Record
                            </button>
                            <a href="{{ route('finances.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
