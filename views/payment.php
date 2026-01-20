<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Fontawesome CDN Link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<body>

  <div class="d-flex align-items-center mt-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

          <div class="card border-0">
            <div class="card-header bg-white border-0 py-4">
              <div class="d-flex justify-content-center align-items-center me-3 text-success">
                <i class="fa-solid fa-hand-holding-dollar fs-1 me-3"></i>
                <h1 class="fw-bold mb-0">Payment</h1>
              </div>
            </div>

            <div class="card-body px-5 py-4">
              <form action="../actions/register.php" method="post" class="text-secondary">

                <div class="row mb-10 w-75">
                    <label for="product_name">Product Name</label>
                    <input type="text" name="product_name" id="product_name" class="form-control border-0 fs-3 fw-bold">
                </div>
                <div class="row mb-10 mt-3">
                    <div class="col-md-6">
                        <label for="total_price" class="form-label">Total Price</label>
                        <input type="text" name="total_price" id="total_price" class="form-control border-0 fs-3 fw-bold">
                    </div>
                    <div class="col-md-6">
                        <label for="buy_quantity" class="form-label">Buy Quantity<span class="text-danger">*</span></label>
                        <input type="text" name="buy_quantity" id="buy_quantity" class="form-control border-0 fs-3 fw-bold">
                        <p class="text-danger">Maximum of 15</p>
                    </div>
                </div>
                <div class="w-75 mb-8 mt-2">
                    <label for="payment" class="form-label">Payment</label>
                    <div class="input-group mx-auto">
                        <span class="input-group-text" style="background color-gray">$</span><input type="number" name="payment" id="payment" class="form-control mx-auto" placeholder="Enter amount">
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 mt-4">Pay</button>
              </form>
            </div>
         </div>
      </div>
    </div>
  </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>

</html>