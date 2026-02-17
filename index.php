<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Store</title>
    <style>
       
        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background:#f4f4f4;
        }

        
        header {
            background:#2c3e50;
            color:white;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap: wrap;
        }
        .logo {
            font-size:22px;
            font-weight:bold;
        }
        nav {
            display:flex;
            align-items:center;
            flex-wrap: wrap;
        }
        nav a {
            color:white;
            margin-left:15px;
            text-decoration:none;
            font-weight:500;
        }
        nav a:hover {
            text-decoration:underline;
        }

        
        #searchBox {
            padding:6px 10px;
            margin-left:15px;
            border-radius:5px;
            border:none;
            font-size:14px;
        }

        /
        .products {
            padding:30px;
            text-align:center;
        }
        .products h2 {
            margin-bottom:20px;
        }

       
        table {
            width:90%;
            margin:0 auto;
            border-collapse: collapse;
            background:white;
            box-shadow:0 4px 6px rgba(0,0,0,0.1);
        }
        th, td {
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }
        th {
            background:#2c3e50;
            color:white;
        }
        tr:hover {
            background:#f1f1f1;
        }
        .btn {
            padding:6px 12px;
            background:#1abc9c;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            text-decoration:none;
        }
        .btn:hover {
            background:#16a085;
        }

        
        @media(max-width:600px){
            nav {
                flex-direction: column;
                align-items: flex-start;
            }
            #searchBox {
                margin:10px 0 0 0;
                width:100%;
            }
            table {
                width:100%;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Shop</div>
    <nav>
       
         <input type="text" id="searchBox" placeholder="Search products..." onkeyup="searchProducts()">
          <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="login.php">Login</a>
       
    </nav>
</header>

<section class="products">
    <h2>All Products</h2>

    <table id="productTable">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price ($)</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <!-- Empty rows (can later be dynamic from database) -->
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><button class="btn">Add to Cart</button></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><button class="btn">Add to Cart</button></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><button class="btn">Add to Cart</button></td>
        </tr>
    </table>
</section>

<script>
function searchProducts() {
    const input = document.getElementById('searchBox').value.toUpperCase();
    const table = document.getElementById('productTable');
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) { // skip header
        let td = tr[i].getElementsByTagName('td')[1]; // Product Name column
        if (td) {
            const textValue = td.textContent || td.innerText;
            if (textValue.toUpperCase().indexOf(input) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>
