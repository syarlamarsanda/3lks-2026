<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Categories - Admin Dashboard</title>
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
        <li><a href="/companies">Companies</a></li>
        <li><a href="/products">Products</a></li>
        <li><a href="/categories" class="active">Categories</a></li>
        <li><a href="/public-products">Public Website</a></li>
      </ul>
    </aside>

    <main class="main">
      <header class="topbar">
        <div>
          <h1>Categories</h1>
          <small>Create and maintain product groups</small>
        </div>
      </header>

      <section class="layout-2" style="grid-template-columns: 1.2fr 2fr;">
        <article class="card">
          <h2>Add Category</h2>
          <form action="/categories" method="POST">
            @csrf
            <div class="form-group">
              <label for="name">Category Name</label>
              <input id="name" name="name" type="text" placeholder="e.g. Beverages" />
            </div>
            <button class="btn btn-primary" type="submit">Add Category</button>
          </form>
        </article>

        <article class="card">
          <div class="section-head">
            <h2>Category List</h2>
            <span class="badge badge-muted">{{ $total }}total</span>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Category Name</th>
                  <th>Products</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($category as $c)
                  <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $c->name }}</td>
                  <td>{{ $c->products->count() }}</td>
                  <td>
                    <form action="/categories/{{ $c->id }}" method="POST">
                       <button class="btn btn-danger">Delete</button>
                    </form>
                    <form action="/categories/{{ $c->id }}" method="POST">
                    <button class="btn btn-danger">Edit</button>
                    </form>
                  </td>
                </tr>
                @endforeach
                
              </tbody>
            </table>
          </div>
        </article>
      </section>
    </main>
  </div>
</body>
</html>