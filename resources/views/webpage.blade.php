@extends('common.main')
@section('title', 'Friends Page')
@section('content')

<style>
    body {
      font-family: 'Lato', Helvetica, sans-serif;
      background-color: #FFF8F0;
    }

    .navbar {
      background-color: #6B3FA0 !important;
      border-bottom: 3px solid #FFD700;
    }
    .navbar-brand b {
      color: #FFD700;
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      letter-spacing: 1px;
    }

    .card-header {
      background-color: #6B3FA0 !important;
      color: #FFD700 !important;
      font-family: 'Playfair Display', serif;
      letter-spacing: 1px;
      border-bottom: 2px solid #FFD700 !important;
    }

    .border-dark {
      border-color: #6B3FA0 !important;
      border-width: 2px !important;
    }

    h4, h5 {
      font-family: 'Playfair Display', serif;
      color: #6B3FA0;
    }

    .btn-primary {
      background-color: #6B3FA0 !important;
      border-color: #6B3FA0 !important;
      color: #FFD700 !important;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .btn-primary:hover {
      background-color: #4a2970 !important;
    }

    .form-control {
      border-color: #6B3FA0;
    }
    .form-control:focus {
      border-color: #FFD700;
      box-shadow: 0 0 0 0.2rem rgba(107, 63, 160, 0.25);
    }

    label {
      color: #4a2970;
      font-weight: 700;
    }

    .dot-divider {
      text-align: center;
      color: #6B3FA0;
      font-size: 1.2rem;
      letter-spacing: 8px;
      margin: 0.5rem 0;
    }

    .highlight-purple {
      background-color: #6B3FA0;
      color: #FFD700;
      padding: 0 4px;
      border-radius: 3px;
    }
    .highlight-yellow {
      background-color: #FFD700;
      color: #4a2970;
      padding: 0 4px;
      border-radius: 3px;
    }

    .fixed-img {
      height: 180px;
      object-fit: cover;
      border-color: #6B3FA0 !important;
    }

    .table thead th {
      font-family: 'Playfair Display', serif;
      border-bottom: 2px solid #6B3FA0;
    }
    .table td, .table th {
      border-top: 1px solid #e0d0f5;
    }
    .text-primary {
      color: #6B3FA0 !important;
    }
    .text-danger {
      color: #FFD700 !important;
      background-color: #6B3FA0;
      padding: 2px 8px;
      border-radius: 4px 4px 0 0;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-dark py-3">
  <a class="navbar-brand" href="#">
    <img src="/images/friends-icon.png" width="40" height="40" class="d-inline-block align-top" alt="">
    <b>FRIENDS PAGE</b>
  </a>
</nav>

<div class="container py-5">
  <div class="row">

    <div class="col-lg-4 col-12">
      <div class="border border-dark">

        <div class="card-header text-center font-weight-bold border border-dark">
          FRIENDS LOGIN FORM
        </div>

        <div class="card-body" style="background:#fff;">
          <form>
            <div class="form-group">
              <label for="exampleInputEmail1">Friendsmail</label>
              <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email">
            </div>
            <div class="form-group">
              <label>Password</label>
              <input type="password" class="form-control" placeholder="Password">
            </div>
            <div class="form-group form-check">
              <input type="checkbox" class="form-check-input" id="check">
              <label class="form-check-label" for="check">Check me out</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit <i class="bi bi-bookmark-heart-fill"></i> </button>
          </form>
        </div>

      </div>
    </div>

    <div class="col-lg-8 col-12">
      <div class="border border-dark" style="background:#fff;">
        <div class="card-body">

          <h4 class="text-center font-weight-bold">ABOUT FRIENDS</h4>
          <div class="dot-divider">. . .</div>

          <p>
            <span class="highlight-purple">Friends</span> is the iconic American sitcom that aired on NBC from
            1994 to 2004, created by David Crane and Marta Kauffman. Set in New York City, it follows six close
            friends — Ross, Rachel, Monica, Chandler, Joey, and Phoebe — through the ups and downs of life,
            love, and careers.
            <br><br>
            The group frequently gathers at <span class="highlight-yellow">Central Perk</span>, their favorite
            coffee house, and across the hall apartments in a Manhattan building. Over 10 seasons and 236
            episodes, the show became one of the most-watched and beloved sitcoms in television history.
          </p>

          <div class="row no-gutters text-center mb-1">
            <div class="col-4 p-2">
              <img src="/images/ross.png" class="img-fluid w-100 border border-dark fixed-img">
            </div>
            <div class="col-4 p-2">
              <img src="/images/rachel.png" class="img-fluid w-100 border border-dark fixed-img" style="background:#FFF5CC;">
            </div>
            <div class="col-4 p-2">
              <img src="/images/monica.png" class="img-fluid w-100 border border-dark fixed-img">
            </div>
          </div>

          <div class="row no-gutters text-center mb-1">
            <div class="col-4 p-2">
              <img src="/images/chandler.png" class="img-fluid w-100 border border-dark fixed-img" style="background:#f3eaff;">
            </div>
            <div class="col-4 p-2">
              <img src="/images/joey.png" class="img-fluid w-100 border border-dark fixed-img">
            </div>
            <div class="col-4 p-2">
              <img src="/images/phoebe.png" class="img-fluid w-100 border border-dark fixed-img" style="background:#FFF5CC;">
            </div>
          </div>

          <div class="dot-divider">. . .</div>

          <h5 class="text-center font-weight-bold mt-2">COMPARE PLANS</h5>

          <table class="table text-center mt-3">
            <thead>
              <tr>
                <th>Feature</th>
                <th class="text-primary">Free</th>
                <th class="text-danger">Pro</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Public</td>
                <td>✔️</td>
                <td>✔️</td>
              </tr>
              <tr>
                <td>Private</td>
                <td>—</td>
                <td>✔️</td>
              </tr>
              <tr>
                <td>Permission</td>
                <td>—</td>
                <td>✔️</td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>

  </div>
</div>

@endsection