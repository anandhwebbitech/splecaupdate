<style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; height: auto; outline: none; text-decoration: none; }
    table { border-collapse: collapse !important; }
    body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
</style>

<body style="background-color:#f2f4f8; margin:0; padding:0;">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:30px 10px;">
            <table width="520" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">
                
                <!-- Header -->
                <tr>
                    <td align="center" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%);padding:20px;">
                        <h2 style="margin:0;font-family:Arial,Helvetica,sans-serif;color:#ffffff;font-weight:500;">
                            SPLECA
                        </h2>
                        <p style="margin:5px 0 0;color:#dbe6ff;font-size:14px;">
                           New Enquiry
                        </p>
                    </td>
                </tr>

                <!-- Success Message -->
                <!-- <tr>
                    <td align="center" style="padding:30px;">
                        <h1 style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:26px;color:#2e7d32;">
                            ✅ Payment Successful
                        </h1>
                        <p style="margin:10px 0 0;color:#555;font-size:15px;">
                            Thank you for supporting our mission.
                        </p>
                    </td>
                </tr> -->

                <!-- Amount -->
                <!-- <tr>
                    <td align="center" style="padding:10px 30px 30px;">
                        <div style="background:#f4f8ff;border:1px solid #dbe6ff;border-radius:6px;padding:20px;">
                            <p style="margin:0;font-size:14px;color:#666;">Amount Paid</p>
                            <h2 style="margin:5px 0 0;font-size:30px;color:#426899;">
                               
                            </h2>
                        </div>
                    </td>
                </tr> -->

                <!-- Details -->
                <tr>
                    <td style="padding:0 30px 30px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:10px 0;color:#666;">Name</td>
                                <td style="padding:10px 0;color:#111;">
                                    {{ $enquiry->name }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:10px 0;color:#666;">Email</td>
                                <td style="padding:10px 0;color:#111;">
                                    {{ $enquiry->email }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:10px 0;color:#666;">Phone</td>
                                <td style="padding:10px 0;color:#111;">
                                    {{ $enquiry->phone }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:10px 0;color:#666;">Product Id</td>
                                <td style="padding:10px 0;color:#111;">
                                    {{ $enquiry->product_id }}
                                </td>
                            </tr>
                            
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" style="background:#f7f7f7;padding:20px;">
                        <p style="margin:0;font-size:13px;color:#777;">
                            Message
                        </p>
                        <p style="margin:5px 0 0;font-size:12px;color:#aaa;">
                             {{ $enquiry->message }}
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>