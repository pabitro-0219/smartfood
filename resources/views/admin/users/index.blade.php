@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="admin-card">
    <div class="card-header">
        <h3 class="card-title">Registered Users <span style="color:#94a3b8;font-size:14px;font-weight:400;">({{ $users->total() }})</span></h3>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:38px;height:38px;background:linear-gradient(135deg,#ff6b35,#e53e3e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:15px;flex-shrink:0;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $user->email }}</td>
                    <td style="font-size:13px;">{{ $user->phone ?? '—' }}</td>
                    <td>
                        <span style="display:inline-flex;align-items:center;gap:4px;background:#fef2ee;color:#ff6b35;padding:2px 10px;border-radius:20px;font-weight:700;font-size:13px;">
                            {{ $user->orders_count }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:#64748b;">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#94a3b8;padding:48px;">No users registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $users->links() }}
    </div>
</div>
@endsection
