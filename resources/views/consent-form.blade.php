<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPPace - Patient Consent Form</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #4B5563;
            font-size: 12px;
            line-height: 1.4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .company-info {
            text-align: center;
        }
        .header-title {
            text-align: center;
            margin-bottom: 10px;
        }
        .title-text {
            background-color: #146434;
            color: white;
            padding: 5px 10px;
            width: 300px;
            border-radius: 30px;
            margin: 0 auto;
            font-weight: bold;
            font-size: 14px;
        }
        h2 {
            color: #146434;
            font-size: 16px;
            margin: 10px 0;
        }
        p {
            margin: 5px 0;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
            margin-bottom: 10px;
        }
        hr {
            margin: 10px 0;
            border: 1px solid #ddd;
        }
        .signature-section {
            margin-top: 20px;
        }
        .signature-section p {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="company-info">
                    <h3 style="margin: 0;">DPPace</h3>
                    <p style="margin: 0;">
                        [Healthcare Facility Name]<br>
                        TEL: {{ $contact_phone }}<br>
                        Email: {{ $contact_email }}<br>
                        Address: {{ $contact_address }}
                    </p>
                </div>
            </div>
            <hr>
            <div class="client-details">
                <p><strong>Date:</strong> {{ $current_year }}</p>
            </div>
            <div class="header-title">
                <p class="title-text">Patient Consent Form</p>
            </div>
            <h2>Purpose</h2>
            <p>
                I consent to the collection, use, and disclosure of my personal and health information by _________________________per the Uganda Data Protection and Privacy Act and our Privacy Policy.
            </p>
            <h2>Information Collected</h2>
            <ul>
                <li><strong>Personal:</strong> Name, date of birth, gender, contact details, ID number.</li>
                <li><strong>Health:</strong> Medical history, diagnosis, treatments, test results.</li>
                <li><strong>Billing:</strong> Insurance details, billing records, payment history.</li>
                <li><strong>Communication:</strong> Emails, appointment records, consent forms.</li>
            </ul>
            <h2>Use of Information</h2>
            <ul>
                <li>Provide healthcare services, including diagnosis and treatment.</li>
                <li>Maintain medical records and improve patient care.</li>
                <li>Process billing and insurance claims.</li>
                <li>Comply with legal requirements.</li>
                <li>Schedule appointments and communicate care details.</li>
                <li>Conduct quality assurance and research (with consent).</li>
            </ul>
            <h2>Data Protection</h2>
            <ul>
                <li>Secure storage of records.</li>
                <li>Data encryption for security.</li>
                <li>Access limited to authorized personnel.</li>
                <li>Staff trained on data privacy.</li>
            </ul>
            <h2>Data Sharing</h2>
            <p>
                Information is not shared without consent, except:
            </p>
            <ul>
                <li>With healthcare providers for care coordination.</li>
                <li>With insurers for claims processing.</li>
                <li>As required by law (e.g., court orders).</li>
                <li>For public health purposes.</li>
            </ul>
            <p>
                Third parties must follow confidentiality standards.
            </p>
            <h2>Your Rights</h2>
            <ul>
                <li><strong>Access:</strong> Request your medical records.</li>
                <li><strong>Correction:</strong> Amend inaccurate information.</li>
                <li><strong>Withdraw Consent:</strong> Limit specific data uses.</li>
                <li><strong>Restrict Processing:</strong> Limit data usage.</li>
                <li><strong>Complain:</strong> Report privacy violations.</li>
            </ul>
            <h2>Consent</h2>
            <p>
                I have read and understood the Privacy Policy of _________________________and consent to the use of my information as described.
            </p>
            <div class="signature-section">
                <p>Patient's Name: _________________________</p>
                <p>Patient's Signature: _________________________</p>
                <p>Doctor's Name: _________________________</p>
                <p>Doctor's Signature: _________________________</p>
            </div>
            <p style="text-align: center; margin-top: 20px;">
                Print Date: {{ $print_date }}
            </p>
        </div>
    </div>
</body>
</html>