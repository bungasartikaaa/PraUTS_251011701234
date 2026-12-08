
@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="card-title">Edit Menu</h5>

                        @include('admin.menus.form', [
                            'formAction' => route('admin.menus.update', $menu->id),
                            'httpMethod' => 'PUT',
                            'menu' => $menu,
                            'submitLabel' => 'Simpan Perubahan',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
    