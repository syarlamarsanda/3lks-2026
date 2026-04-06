<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Companies - Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar">
      <div class="brand">
        <span class="brand-badge">PM</span>
        <div>Admin Panel</div>
      </div>
      <ul class="nav-list">
        <li><a href="/dashboard">Dashboard</a></li>
        <li><a href="/companies" class="active">Companies</a></li>
        <li><a href="/products">Products</a></li>
        <li><a href="/categories">Categories</a></li>
        <li><a href="/public-products">Public Website</a></li>
      </ul>
    </aside>

    <main class="main">
      <header class="topbar">
        <div>
          <h1>Companies</h1>
          <small>Manage company profiles and status</small>
        </div>
        <a class="btn btn-primary" href="/company-create">Add Company</a>
      </header>

      <section class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($company as $cmp)
              <tr>
                <td><a href="/company-detail">{{ $cmp->name }}</a></td>
                <td>{{ $cmp->email }}</td>
                <td>{{ $cmp->telephone }}</td>
                <td>
                  @if ($cmp->is_active)
                   <span class="badge badge-success">Active</span></td>
                  @endif
                <td>
                  <div class="actions">
                    <form action="/companies/{{ $cmp->id }}"><button class="btn btn-outline">Edit</button></form>
                    
                   @if (!$cmp->is_active)
                        <button class="btn btn-danger">Deactivate</button>
                   @endif
                  </div>
                </td>
              </tr>
                  
              @endforeach
              
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</body>
</html>