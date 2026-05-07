<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Partner</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            margin-left: 285px;
            padding: 30px;
        }

        .edit-card {
            max-width: 950px;
            margin: auto;
            background: #fff;
            border: none;
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .edit-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 32px;
        }

        .edit-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .edit-header p {
            margin: 8px 0 0;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
        }

        .form-body {
            padding: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select,
        textarea {
            border-radius: 14px;
            border: 1px solid #dbe4ee;
            padding: 12px 14px;
            min-height: 48px;
            box-shadow: none !important;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0077b6;
        }

        .btn-row {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .btn-save {
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, #00679e, #008ab6);
            color: #fff;
        }

        .btn-back {
            background: #e2e8f0;
            color: #0f172a;
            border: none;
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .status-note {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            border-radius: 16px;
            padding: 14px 16px;
            font-size: 14px;
            margin-bottom: 22px;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .edit-header h2 {
                font-size: 24px;
            }

            .form-body {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="edit-card">
            <div class="edit-header">
                <h2>Edit Partner</h2>
                <p>Update partner basic details and status from this page.</p>
            </div>

            <div class="form-body">
                <div class="status-note">
                    Current Partner ID: <strong>{{ $partner->id }}</strong>
                </div>
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
                <form action="/update-partner/{{ $partner->id }}" method="POST">
                    @csrf
                    
                    <div class="section-title">Basic Information</div>

                    <div class="row g-4 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $partner->name) }}">
                            @error('name')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $partner->company_name) }}">
                            @error('company_name')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $partner->phone) }}">
                            @error('phone')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" value="{{ old('email', $partner->email) }}">
                            @error('email')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Aadhaar Number</label>
                            <input type="text" name="aadhaar_number" class="form-control" value="{{ old('aadhaar_number', $partner->aadhaar_number) }}">
                            @error('aadhaar_number')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ old('status', $partner->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $partner->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $partner->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="section-title">Address Details</div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control">{{ old('address', $partner->address) }}</textarea>
                            @error('address')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $partner->city) }}">
                            @error('city')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $partner->state) }}">
                            @error('state')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $partner->pincode) }}">
                            @error('pincode')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="btn-row mt-4">
                        <button type="submit" class="btn-save">Update Partner</button>
                        <a href="/all-partners" class="btn-back">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>