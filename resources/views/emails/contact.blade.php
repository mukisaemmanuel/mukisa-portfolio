<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<style>
body {
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
line-height: 1.6;
color: #1a202c;
background-color: #f7fafc;
margin: 0;
padding: 0;
}
.wrapper {
width: 100%;
padding: 40px 0;
background-color: #f7fafc;
}
.container {
max-width: 600px;
margin: 0 auto;
background: #ffffff;
border-radius: 12px;
overflow: hidden;
box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
border: 1px solid #e2e8f0;
}
.header {
background-color: #4f46e5;
padding: 30px;
text-align: center;
}
.header h1 {
color: #ffffff;
margin: 0;
font-size: 24px;
letter-spacing: -0.025em;
}
.content {
padding: 40px;
}
.field-group {
margin-bottom: 25px;
}
.label {
font-size: 12px;
font-weight: 700;
color: #6366f1;
text-transform: uppercase;
letter-spacing: 0.05em;
margin-bottom: 8px;
display: block;
}
.value {
font-size: 16px;
color: #2d3748;
background: #f8fafc;
padding: 12px 15px;
border-radius: 8px;
border: 1px solid #edf2f7;
}
.message-box {
white-space: pre-wrap;
line-height: 1.8;
}
.footer {
padding: 20px;
text-align: center;
font-size: 12px;
color: #a0aec0;
border-top: 1px solid #edf2f7;
}
</style>
</head>
<body>
<div class="wrapper">
<div class="container">
<!-- Header -->
<div class="header">
<h1>New Portfolio Inquiry</h1>
</div>

        <!-- Main Content -->
        <div class="content">
            <!-- Name Field -->
            <div class="field-group">
                <span class="label">Sender Name</span>
                <div class="value">{{ $data['name'] }}</div>
            </div>

            <!-- Email Field -->
            <div class="field-group">
                <span class="label">Email Address</span>
                <div class="value">{{ $data['email'] }}</div>
            </div>

            <!-- Subject Field -->
            <div class="field-group">
                <span class="label">Inquiry Type</span>
                <div class="value">
                    @if($data['subject'] === 'vcjj')
                        <strong>VCJJ (Priority)</strong>
                    @else
                        {{ ucwords(str_replace('-', ' ', $data['subject'])) }}
                    @endif
                </div>
            </div>

            <!-- Message Field -->
            <div class="field-group">
                <span class="label">Message</span>
                <div class="value message-box">{{ $data['message'] }}</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Sent from Mukisa Systems Portfolio Contact Form
        </div>
    </div>
</div>


</body>
</html>