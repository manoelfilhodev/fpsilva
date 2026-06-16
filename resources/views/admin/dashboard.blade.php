@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-4">
    <div class="panel metric"><span>Serviços</span><strong>{{ $serviceCount }}</strong></div>
    <div class="panel metric"><span>Galeria</span><strong>{{ $galleryCount }}</strong></div>
    <div class="panel metric"><span>Banners</span><strong>{{ $bannerCount }}</strong></div>
    <div class="panel metric"><span>Novos orçamentos</span><strong>{{ $newBudgetCount }}</strong></div>
</div>
<div class="panel" style="margin-top:20px">
    <h3>Solicitações recentes</h3>
    <table><thead><tr><th>Nome</th><th>Telefone</th><th>Serviço</th><th>Status</th><th></th></tr></thead><tbody>
        @foreach($latestBudgetRequests as $request)
            <tr><td>{{ $request->name }}</td><td>{{ $request->phone }}</td><td>{{ $request->service_type }}</td><td>{{ $request->status }}</td><td><a class="button button-outline" href="{{ route('admin.budget-requests.show', $request) }}">Ver</a></td></tr>
        @endforeach
    </tbody></table>
</div>
@endsection
