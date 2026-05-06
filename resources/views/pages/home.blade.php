@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Payments</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <section class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">PayGateA</h2>
                <button type="button"
                        data-action="pay"
                        data-provider="paygate_a"
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:opacity-50">
                    Оплатить
                </button>
            </div>
            <div data-list="paygate_a" class="flex flex-col gap-2"></div>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold">PayGateB</h2>
                <button type="button"
                        data-action="pay"
                        data-provider="paygate_b"
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:opacity-50">
                    Оплатить
                </button>
            </div>
            <div data-list="paygate_b" class="flex flex-col gap-2"></div>
        </section>
    </div>
@endsection
