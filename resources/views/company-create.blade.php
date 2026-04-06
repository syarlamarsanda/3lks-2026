<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Companies - Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

  <form class="card" method="POST" action="/company">
    @csrf
    @method('POST')
        <section class="layout-2">
          <div>
            <div class="form-group">
              <label for="name">Name</label>
              <input id="name" name="name" type="text" placeholder="name company" />
            </div>
            <div class="form-group">
              <label for="address">Address</label>
              <input id="address" name="address" type="text" placeholder="address company" />
            </div>
            <div class="form-group">
              <label for="telephone">Telephone</label>
              <textarea id="telephone" name="telephone" placeholder="telephone company"></textarea>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <textarea id="email" name="email" placeholder="email company"></textarea>
            <div class="form-group">
              <label for="owner_name">Owner Name</label>
              <input id="owner_name" name="owner_name" type="text" placeholder="name owner" />
            </div>
            <div class="form-group">
              <label for="owner_email">Owner email</label>
              <input id="owner_email" name="owner_email" type="text" placeholder="owner email" />
            </div>
            <div class="form-group">
              <label for="owner_mobile">Owner mobile number</label>
              <textarea id="owner_mobile" name="owner_mobile" placeholder="owner mobile number"></textarea>
            </div>
            <div class="form-group">
              <label for="contact_name">contact Name</label>
              <input id="owner_name" name="owner_name" type="text" placeholder="contact owner" />
            </div>
            <div class="form-group">
              <label for="contact_email">contact email</label>
              <input id="owner_email" name="owner_email" type="text" placeholder="contact email" />
            </div>
            <div class="form-group">
              <label for="contact_mobile">contact mobile number</label>
              <textarea id="owner_mobile" name="owner_mobile" placeholder="contact mobile number"></textarea>
            </div>
            
        <div class="actions" style="margin-top:1rem;">
          <button class="btn btn-primary" type="submit">Save Product</button>
          <button class="btn btn-outline" type="reset">Reset</button>
        </div>
      </form>
 
</body>

</html>