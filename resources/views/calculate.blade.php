@extends('common.main')
@section('content')

<body style="font-family: Arial, sans-serif; background: linear-gradient(180deg, #f8e4ca 0%, #f9f1e8 100%); color: #2a2a2a; margin: 0; padding: 0;">
  <div class="container page-card">
    <div class="mb-3">
  <label for="formFile" class="form-label">Default file input example</label>
  <input class="form-control" type="file" id="formFile">
</div>
<div class="mb-3">
  <label for="formFileMultiple" class="form-label">Multiple files input example</label>
  <input class="form-control" type="file" id="formFileMultiple" multiple>
</div>
<div class="mb-3">
  <label for="formFileDisabled" class="form-label">Disabled file input example</label>
  <input class="form-control" type="file" id="formFileDisabled" disabled>
</div>
<div class="mb-3">
  <label for="formFileSm" class="form-label">Small file input example</label>
  <input class="form-control form-control-sm" id="formFileSm" type="file">
</div>
<div>
  <label for="formFileLg" class="form-label">Large file input example</label>
  <input class="form-control form-control-lg" id="formFileLg" type="file">
</div>
    <div class="result-list">
      <h1>PRODUCT: {{ $product }}</h1>
      <h1>QUOTIENT: {{ $quotient }}</h1>
      <h1>DIFFERENCE: {{ $difference }}</h1>
      <h1>SUM: {{ $sum }}</h1>
      <div class="g-button">
        <input type="button" id="" value="Calculate">
      </div>
    </div>

</div>


  <div class="container border" >
    <div class = "row" >
      <div class = "col-lg-6 border"> col 6 </div>
       <div class = "col-lg-6 border"> col 6 </div>
       <div class = "col-lg-6 border"> col 6 </div>
    </div>

    <div class = "row" >
      <div class = "col-lg-4 col-md-6 col-sm-12"> 
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
      </div>
       <div class = "col-lg-4 col-md-6 col-sm-12"> 
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
       </div>
       <div class = "col-lg-4 col-md-6 col-sm-12">
        <label for="formFileMultiple" class="form-label">Multiple files input example</label>
        <input class="form-control" type="file" id="formFileMultiple" multiple>
       </div>
    </div>
  </div>
</body>
<style>
  body {
    font-family: Arial, sans-serif;
    background: linear-gradient(180deg, #f8e4ca 0%, #f9f1e8 100%);
    color: #2a2a2a;
    margin: 0;
    padding: 0;
  }

  .page-card {
    max-width: 980px;
    margin: 24px auto;
    padding: 24px;
    background: rgba(255, 255, 255, 0.98);
    border-radius: 18px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.09);
    border: 1px solid rgba(0, 0, 0, 0.08);
  }

  .mb-3 {
    margin-bottom: 18px;
  }

  .form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #3a3a3a;
  }

  .form-control {
    border-radius: 12px;
    border: 1px solid rgba(0, 0, 0, 0.12);
  }

  .form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.18);
    border-color: rgba(59, 130, 246, 0.6);
  }

  .result-list {
    padding: 20px;
    margin-top: 18px;
    background: #fafafa;
    border-radius: 16px;
    border: 1px solid rgba(0, 0, 0, 0.06);
  }

  .result-list h1 {
    font-size: 1rem;
    line-height: 1.6;
    margin: 10px 0;
    color: #1f1f1f;
  }

  .g-button input {
    width: 100%;
    padding: 12px 16px;
    margin-top: 16px;
    border-radius: 12px;
    background: #38755b;
    border: none;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
  }

  .g-button input:hover {
    background: #2f624f;
  }

  .container.border {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 14px;
    padding: 18px;
    border: 1px solid rgba(0, 0, 0, 0.08);
  }

  .row > div {
    border: none;
  }

@endsection