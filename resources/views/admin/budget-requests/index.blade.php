@extends('layouts.admin')
@section('title', 'Solicitações de orçamento')
@section('content')
<div class="panel"><table><thead><tr><th>Data</th><th>Nome</th><th>Telefone</th><th>Serviço</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($requests as $request)
    <tr><td>{{ $request->created_at->format('d/m/Y H:i') }}</td><td>{{ $request->name }}</td><td>{{ $request->phone }}</td><td>{{ $request->service_type }}</td><td>{{ $request->status }}</td><td><a class="button button-outline" href="{{ route('admin.budget-requests.show', $request) }}">Ver</a></td></tr>
@endforeach
</tbody></table>{{ $requests->links() }}</div>
@endsection
