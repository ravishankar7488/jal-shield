<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Partner</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .main-content {
            margin-left: 285px;
            padding: 30px;
            min-height: 100vh;
        }

        .form-card {
            max-width: 850px;
            margin: 20px auto;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: white;
            padding: 30px;
        }

        .form-header h2 {
            margin: 0;
            font-weight: 700;
        }

        .form-header p {
            margin: 8px 0 0;
            opacity: 0.9;
        }

        .form-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
            border-color: #2563eb;
        }

        .submit-btn {
            background: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        .optional-text {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0 !important;
                padding: 20px !important;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="form-card">
            <div class="form-header">
                <h2>Register Partner</h2>
                <p>Fill in the details below to create a new partner account.</p>
            </div>

            <div class="form-body">
                @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
                @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oops! Something went wrong:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <form action="/partner/register" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input required type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input required type="text" name="phone" class="form-control" placeholder="Enter phone number" value="{{ old('phone') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input required type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Aadhaar Number <span class="optional-text">(Optional)</span></label>
                            <input type="text" name="aadhaar_number" class="form-control" placeholder="Enter Aadhaar number" value="{{ old('aadhaar_number') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Company Name <span class="optional-text">(Optional)</span></label>
                            <input type="text" name="company_name" class="form-control" placeholder="Enter company name" value="{{ old('company_name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" placeholder="Enter city" value="{{ old('city') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" placeholder="Enter state" value="{{ old('state') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" placeholder="Enter pincode" value="{{ old('pincode') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="Enter full address">{{ old('address') }}</textarea>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary submit-btn">
                                Create Partner
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>