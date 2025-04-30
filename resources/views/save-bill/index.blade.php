<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif;">

        <div class="bill-box" style="width: 700px; margin: auto; padding: 15px; border:1px solid #000; font-size: 13px;">

            <!-- Header Section: Left and Right Side -->
            <table class="table table-borderless">
                <tr>
                    <!-- Left Side -->
                    <td>
                        <p style="margin-bottom: 5px;"><strong>Name:</strong> Sonu</p>
                        <p style="margin-bottom: 5px;"><strong>P.No:</strong>9988776655</p>
                        <p style="margin-bottom: 5px;"><strong>ID:</strong>001</p>
                        <p style="margin-bottom: 5px;"><strong>GST No:</strong>09AAACH7409R1ZZ</p>
                    </td>
                    <!-- Right Side -->
                    <td class="text-right">
                        <p style="margin-bottom: 5px;"><strong>Invoice No:</strong>{{isset($billData) ? $billData['bill_no'] : '---'}}</p>
                        <p style="margin-bottom: 5px;"><strong>Date:</strong> 22-03-2025</p>
                        <p style="margin-bottom: 5px;"><strong>Time:</strong>10:00 PM</p>
                        <p style="margin-bottom: 5px;"><strong>S.Titching HSN	:</strong>001</p>
                    </td>
                </tr>
            </table>

            <!-- Main Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>S.No</th>
                            <th>HSN Code</th>
                            <th>Fabric Quantity</th>
                            <th>Fabric Total</th>
                            <th>Stitching HSN</th>
                            <th>S.Titching Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>34012</td>
                            <td>MPD001 | 2300 x 1</td>
                            <td>2300</td>
                            <td>35033</td>
                            <td>8100</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>34033</td>
                            <td>MPD002 | 4000 x 2</td>
                            <td>8000</td>
                            <td>36021</td>
                            <td>7200</td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                            <td>
                                <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                                <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                                <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">10,300</p>
                            </td>
                            <td></td>
                            <td>
                                <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                                <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                                <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">16,100</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <p style="margin-bottom: 0px;">Sub Total</p>
                            </td>
                            <td colspan="4"><p style="margin-bottom: 0px;">Fabric + Stitching including GST</p>  </td>
                            <td>
                                <p style="margin-bottom: 0px;">= 26400</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                              Sales Person Name
                            </td>
                            <td colspan="1">
                                Ramesh
                            </td>
                            <td colspan="2">
                                <p style="margin-bottom: 0px;">After Discount</p>
                            </td>
                            <td colspan="1">
                                <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px; margin-bottom: 0px;">24,800</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                           
                            <td colspan="2">
                                Advance
                            </td>
                            <td colspan="1">
                                1000
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                           
                            <td colspan="2">
                                Pending 
                            </td>
                            <td colspan="1">
                                1000
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                           
                            <td colspan="2">
                                Credit
                            </td>
                            <td colspan="1">
                                1000
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- GST Section -->
           

            <!-- Subtotal and Discount -->
            

            <!-- Salesperson and Payment Summary -->
          

    <!-- Bootstrap JS & Dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
