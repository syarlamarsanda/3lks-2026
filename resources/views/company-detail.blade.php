<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Company Detail - Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/style.css')}}" />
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
          <h1>{{ $company->name }}</h1>
          <small>{{ $company->id }}</small>
        </div>
        @if ($company->is_active ?? 1:0)
        <span class="badge badge-success">Active</span>
        @endif
        
      </header>

      <section class="layout-3 page-section">
        <article class="card">
          <h3>Company Info</h3>
          <p><strong>Address:</strong>{{ $company->name }}</p>
          <p><strong>Telephone:</strong> {{ $company->telephone }}</p>
          <p><strong>Email:</strong> {{ $company->email }}</p>
        </article>
        <article class="card">
          <h3>Owner</h3>
          <p><strong>Name:</strong> {{ $company->owner->name }}</p>
          <p><strong>Mobile:</strong>{{ $company->owner->mobile_number }}</p>
          <p><strong>Email:</strong> {{ $company->owner->email }}</p>
        </article>
        <article class="card">
          <h3>Main Contact</h3>
          <p><strong>Name:</strong> {{ $company->contact->name }}</p>
          <p><strong>Mobile:</strong> {{ $company->contact->mobile_number }}</p>
          <p><strong>Email:</strong> {{ $company->contact->email }}</p>
        </article>
      </section>

      <section class="card page-section">
        <div class="section-head">
          <h2>Related Products</h2>
          <a class="btn btn-primary" href="product-form.html">Add Product</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>GTIN</th>
                <th>Name</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($company as $cmp)
              <tr>
                <td>{{ $cmp->gtin }}</td>
                <td>{{ $cmp->name }}</td>
                <td>{{ $cmp->brand }}/td>
                <td>{{ $cmp->category->name }}</td>
                <td><span class="badge badge-success">Visible</span></td>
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