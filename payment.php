<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<!-- 连接 CSS -->
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="payment-container">

<h2>Payment Page</h2>

<form action="payment_success.php" method="POST" onsubmit="return validatePayment()">

<div class="payment-method">
<p>Select Payment Method</p>

<label>
<input type="radio" name="payment_method" value="card" checked onclick="showMethod()"> Card
</label>

<label>
<input type="radio" name="payment_method" value="fpx" onclick="showMethod()"> FPX
</label>

<label>
<input type="radio" name="payment_method" value="ewallet" onclick="showMethod()"> E-Wallet
</label>
</div>

<!-- Card -->
<div id="cardBox">
<p>Card Number</p>
<input type="text" name="card_number">

<p>Expiry Date</p>
<input type="text" name="expiry">
</div>

<!-- FPX -->
<div id="fpxBox" style="display:none;">
<p>Select Bank</p>
<select name="bank">
<option value="">--Select Bank--</option>
<option>Maybank</option>
<option>CIMB</option>
<option>Public Bank</option>
</select>
</div>

<!-- Ewallet -->
<div id="ewalletBox" style="display:none;">
<p>Select E-Wallet</p>
<select name="ewallet">
<option value="">--Select--</option>
<option>Touch n Go</option>
<option>GrabPay</option>
<option>ShopeePay</option>
</select>
</div>

<br>
<button type="submit" class="pay-btn">Pay Now</button>

</form>
</div>

<script>
// 切换付款方式
function showMethod(){
  let method = document.querySelector('input[name="payment_method"]:checked').value;

  document.getElementById("cardBox").style.display="none";
  document.getElementById("fpxBox").style.display="none";
  document.getElementById("ewalletBox").style.display="none";

  if(method=="card") document.getElementById("cardBox").style.display="block";
  else if(method=="fpx") document.getElementById("fpxBox").style.display="block";
  else document.getElementById("ewalletBox").style.display="block";
}

// 验证
function validatePayment(){
  let method = document.querySelector('input[name="payment_method"]:checked').value;

  if(method=="card"){
    let card = document.querySelector('[name="card_number"]').value;
    let expiry = document.querySelector('[name="expiry"]').value;

    if(card=="" || expiry==""){
      alert("Please fill card details");
      return false;
    }
  }

  if(method=="fpx"){
    let bank = document.querySelector('[name="bank"]').value;
    if(bank==""){
      alert("Please select bank");
      return false;
    }
  }

  if(method=="ewallet"){
    let wallet = document.querySelector('[name="ewallet"]').value;
    if(wallet==""){
      alert("Please select e-wallet");
      return false;
    }
  }

  return true;
}
</script>

</body>
</html>