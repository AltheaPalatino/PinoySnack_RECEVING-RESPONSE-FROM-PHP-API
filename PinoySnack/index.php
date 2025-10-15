<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Classic Pinoy Snacks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css"> 
</head>
<body>
  <div class="container py-5">
    <h1 class="text-center mb-4 fw-bold">Classic Pinoy Snacks</h1>
    <p class="text-center text-secondary mb-5">Enter your cash and quantity to buy your favorite old time snacks!</p>

    <div class="row justify-content-center g-4">

      <!-- Chiz Curls -->
      <div class="col-md-4">
        <div class="card snack-card shadow-sm">
          <img src="img/ChizCurls.png" class="card-img-top" alt="Chiz Curls">
          <div class="card-body text-center">
            <h5 class="card-title fw-semibold">Chiz Curls</h5>
            <p class="text-muted mb-2">₱15 each</p>
            <form id="form1">
              <input type="hidden" name="price" value="15">
              <div class="mb-2">
                <input type="number" name="cash" class="form-control" placeholder="Enter cash">
              </div>
              <div class="mb-2">
                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
              </div>
              <button class="btn btn-nude w-100">Buy Chiz Curls</button>
            </form>
            <div class="mt-3 fw-bold" id="result1"></div>
          </div>
        </div>
      </div>

      <!-- Super Crunch -->
      <div class="col-md-4">
        <div class="card snack-card shadow-sm">
          <img src="img/SuperCrunch.png" class="card-img-top" alt="Super Crunch">
          <div class="card-body text-center">
            <h5 class="card-title fw-semibold">Super Crunch</h5>
            <p class="text-muted mb-2">₱20 each</p>
            <form id="form2">
              <input type="hidden" name="price" value="20">
              <div class="mb-2">
                <input type="number" name="cash" class="form-control" placeholder="Enter cash">
              </div>
              <div class="mb-2">
                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
              </div>
              <button class="btn btn-nude w-100">Buy Super Crunch</button>
            </form>
            <div class="mt-3 fw-bold" id="result2"></div>
          </div>
        </div>
      </div>

      <!-- Voice -->
      <div class="col-md-4">
        <div class="card snack-card shadow-sm">
          <img src="img/Voice.png" class="card-img-top" alt="Voice">
          <div class="card-body text-center">
            <h5 class="card-title fw-semibold">Voice</h5>
            <p class="text-muted mb-2">₱10 each</p>
            <form id="form3">
              <input type="hidden" name="price" value="10">
              <div class="mb-2">
                <input type="number" name="cash" class="form-control" placeholder="Enter cash">
              </div>
              <div class="mb-2">
                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
              </div>
              <button class="btn btn-nude w-100">Buy Voice</button>
            </form>
            <div class="mt-3 fw-bold" id="result3"></div>
          </div>
        </div>
      </div>

    </div>
  </div>

 <script>
  async function handleForm(formId, resultId) {
    const form = document.getElementById(formId);
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const response = await fetch('api.php', { method: 'POST', body: data });
      const result = await response.json();
      const output = document.getElementById(resultId);
      output.textContent = result.message;
      if (result.success) {
        output.style.color = "#5c4033"; 
      } else {
        output.style.color = "#8b5e3c"; 
      }
      if (result.success) form.reset(); 
    });
  }

  handleForm('form1', 'result1');
  handleForm('form2', 'result2');
  handleForm('form3', 'result3');
</script>
</body>
</html>
