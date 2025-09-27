
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bishoftu Water Billing System</title>
    <style>
        /* Reset and base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #e0f7fa;
            color: #004d40;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #00796b;
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        header h1 {
            font-size: 2rem;
            letter-spacing: 2px;
        }

        main {
            flex-grow: 1;
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 1rem;
            text-align: center;
        }

        main h2 {
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }

        main p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            color: #00695c;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        nav a {
            background-color: #004d40;
            color: white;
            padding: 0.85rem 1.6rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            min-width: 130px;
        }

        nav a:hover {
            background-color: #00796b;
        }

        footer {
            background-color: #004d40;
            color: white;
            text-align: center;
            padding: 1rem 1rem;
            font-size: 0.9rem;
            margin-top: 3rem;
        }

        @media (max-width: 480px) {
            main {
                margin: 2rem 1rem;
            }
            nav a {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Bishoftu Water Billing System and Sewerage Authority  </h1>
    </header>
   
</div>

    
    <main>
        <h2>Welcome to the Online Water Billing System</h2>
        <p>
            Efficiently manage your water bills and meter readings online with Bishoftu Water Supply and Sewerage Authority's official platform. 
            Register as a customer, view your bills, make payments, or manage the system as an administrator.
        </p>
        <nav>
        <a href="admin_login.html">Admin Login</a>
        <a href="customer_login.html">Customer Login</a>
        <a href="register.html">Register</a>
                <a href="contact.php">Contact</a>
        <a href="about.php">About</a>
        </nav>
        
    </main>
    <footer>
        &copy; 2025 Bishoftu Water Supply and Sewerage Authority. All rights reserved.
    </footer>
</body>
</html>