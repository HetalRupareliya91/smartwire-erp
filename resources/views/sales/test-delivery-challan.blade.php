<!DOCTYPE html>
<html>
<head>
    <title>Test Delivery Challan PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Test Delivery Challan PDF Generation</h1>
        
        <form id="deliveryChallanForm">
            <div class="form-group">
                <label for="orderId">Order ID:</label>
                <input type="number" id="orderId" name="orderId" required placeholder="Enter order ID">
            </div>
            
            <button type="submit">Generate Delivery Challan PDF</button>
        </form>
        
        <div id="result" class="result" style="display: none;"></div>
    </div>

    <script>
        document.getElementById('deliveryChallanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const orderId = document.getElementById('orderId').value;
            const resultDiv = document.getElementById('result');
            
            if (!orderId) {
                resultDiv.innerHTML = '<p class="error">Please enter an order ID</p>';
                resultDiv.style.display = 'block';
                return;
            }
            
            // Show loading message
            resultDiv.innerHTML = '<p>Generating PDF...</p>';
            resultDiv.style.display = 'block';
            
            // Make AJAX request to generate PDF
            fetch(`/api/sales/delivery/challan/pdf/download/${orderId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    resultDiv.innerHTML = `
                        <p class="success">PDF generated successfully!</p>
                        <p><a href="${data.file_url}" target="_blank">Download PDF</a></p>
                        <p>File name: ${data.file_name}</p>
                    `;
                } else {
                    resultDiv.innerHTML = `<p class="error">Error: ${data.message}</p>`;
                }
            })
            .catch(error => {
                resultDiv.innerHTML = `<p class="error">Error: ${error.message}</p>`;
            });
        });
    </script>
</body>
</html>