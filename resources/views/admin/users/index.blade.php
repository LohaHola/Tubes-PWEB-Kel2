<x-app-layout>
    <x-slot name="header">
        <h2>Kelola Pengguna</h2>
    </x-slot>

    <style>
        .wrap { max-width: 1100px; margin: 3rem auto; padding: 0 1.5rem; }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: #2C2416;
        }
        .page-title span {
            font-size: 0.85rem;
            color: #8C7B6B;
            font-family: 'DM Sans', sans-serif;
            margin-left: 0.5rem;
        }

        .alert {
            padding: 0.875rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #4caf50; }
        .alert-error   { background: #fce8e6; color: #b71c1c; border-left: 4px solid #e53935; }

        .table-wrap {
            background: #fff;
            border-radius: 14px;
            border: 1.5px solid #f0e8e0;
            box-shadow: 0 2px 10px rgba(44,36,22,0.05);
            overflow: hidden;
        }

        .data-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        .data-table th {
            background: #2C2416;
            color: #c9b99a;
            padding: 1rem 1.1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }
        .data-table td {
            padding: 0.9rem 1.1rem;
            border-bottom: 1px solid #f5ede4;
            color: #2C2416;
            vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #fdf9f5; }

        /* Avatar circle */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
            color: #fff;
        }
        .avatar-admin { background: linear-gradient(135deg, #C4613A, #A04E2E); }
        .avatar-user  { background: linear-gradient(135deg, #3A5A40, #2C4030); }

        .user-cell { display: flex; align-items: center; gap: 0.875rem; }
        .user-name  { font-weight: 600; color: #2C2416; }
        .user-email { font-size: 0.8rem; color: #8C7B6B; }

        /* Role badge */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .role-admin { background: rgba(196,97,58,0.12); color: #C4613A; border: 1px solid rgba(196,97,58,0.3); }
        .role-user  { background: rgba(58,90,64,0.1);  color: #3A5A40;  border: 1px solid rgba(58,90,64,0.25); }

        /* "You" badge */
        .you-badge {
            display: inline-block;
            background: #FAF6F0;
            color: #8C7B6B;
            border: 1px solid #E8D5B7;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 0.4rem;
        }

        /* Role change form inline */
        .role-form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .role-select {
            padding: 0.45rem 0.75rem;
            border: 1.5px solid #ddd5c8;
            border-radius: 7px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.84rem;
            color: #2C2416;
            background: #fff;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .role-select:focus { border-color: #C4613A; }

        .btn-save-role {
            padding: 0.45rem 1rem;
            background: #C4613A;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }
        .btn-save-role:hover { background: #A04E2E; }

        .td-locked {
            font-size: 0.8rem;
            color: #8C7B6B;
            font-style: italic;
        }

        /* Joined date */
        .td-date { font-size: 0.8rem; color: #8C7B6B; white-space: nowrap; }
    </style>

    <div class="wrap">
        <div class="toolbar">
            <h1 class="page-title">
                Daftar Pengguna
                <span>({{ $users->count() }} akun)</span>
            </h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pengguna</th>
                        <th>Role Saat Ini</th>
                        <th>Bergabung</th>
                        <th>Ubah Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $i => $user)
                    @php $isSelf = $user->id === Auth::id(); @endphp
                    <tr>
                        <td style="color:#8C7B6B;font-size:0.8rem;">{{ $i + 1 }}</td>

                        <td>
                            <div class="user-cell">
                                <div class="avatar {{ $user->role === 'admin' ? 'avatar-admin' : 'avatar-user' }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="user-name">
                                        {{ $user->name }}
                                        @if($isSelf)
                                            <span class="you-badge">Anda</span>
                                        @endif
                                    </div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                {{ $user->role === 'admin' ? '👑 Admin' : '👤 User' }}
                            </span>
                        </td>

                        <td class="td-date">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td>
                            @if($isSelf)
                                <span class="td-locked">— Tidak bisa diubah</span>
                            @else
                                <form action="{{ route('users.updateRole', $user) }}"
                                      method="POST" class="role-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="role-select">
                                        <option value="user"  {{ $user->role === 'user'  ? 'selected' : '' }}>👤 User</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>👑 Admin</option>
                                    </select>
                                    <button type="submit" class="btn-save-role">Simpan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
