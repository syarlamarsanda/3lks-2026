<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Companies - Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

  <form class="card" method="POST" action="/categories/{id}">
    @csrf
    @method('PUT')
        <section class="layout-2">
          <div>
            <div class="form-group">
              <label for="name">Name</label>
              <input id="name" name="name" type="text" placeholder="name category" value="{{ $category->name }}" />
            </div>
            
        <div class="actions" style="margin-top:1rem;">
          <button class="btn btn-primary" type="submit">Save Product</button>
          <button class="btn btn-outline" type="reset">Reset</button>
        </div>
      </form>
  
</body>

</html>