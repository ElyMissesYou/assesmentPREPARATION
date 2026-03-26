<!DOCTYPE html>
<html>
<head>
<title>Fruit Store </title>
<style>
body {
    font-family: Arial;
    text-align: center;
}

.fruit {
    border: 1px solid black;
    margin: 10px;
    padding: 10px;
    display: inline-block;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background: white;
    padding: 20px;
    margin: 15% auto;
    width: 300px;
}
</style>
</head>
<body>

<h1>Fruit Store</h1>

<div class="fruit">
<h3>Apple</h3>
<p>₱20</p>
<button onclick="addToCart('Apple',20)">Add to Cart</button>
</div>

<div class="fruit">
<h3>Banana</h3>
<p>₱10</p>
<button onclick="addToCart('Banana',10)">Add to Cart</button>
</div>

<div class="fruit">
<h3>Mango</h3>
<p>₱30</p>
<button onclick="addToCart('Mango',30)">Add to Cart</button>
</div>

<h2>Total: ₱<span id="total">0</span></h2>

<button onclick="openModal()">Purchase</button>

<div id="purchaseModal" class="modal">
  <div class="modal-content">
    <h3>Enter Name</h3>
    <input type="text" id="customerName"><br><br>

    <button onclick="submitOrder()">Confirm Purchase</button>
    <button onclick="closeModal()">Cancel</button>
  </div>
</div>

<script>
let total = 0;
let cart = [];

function addToCart(name, price) {
    total += price;
    cart.push(name);
    document.getElementById("total").innerText = total;
}

function openModal() {
    document.getElementById("purchaseModal").style.display = "block";
}

function closeModal() {
    document.getElementById("purchaseModal").style.display = "none";
}

function submitOrder() {
    let name = document.getElementById("customerName").value;

    fetch("save_order.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            customer: name,
            items: cart.join(", "),
            total: total
        })
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        location.reload();
    });
}
</script>

</body>
</html>