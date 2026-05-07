<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body { margin: 0; background: #f4f7fb; font-family: Arial, sans-serif; color: #0f172a; }
        .main-content { margin-left: 285px; padding: 30px; min-height: 100vh; }
        .form-card { max-width: 940px; margin: 0 auto; background: #fff; border-radius: 28px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08); overflow: hidden; }
        .form-header { background: linear-gradient(135deg, #0077b6, #00a8e8); color: #fff; padding: 30px; display: flex; justify-content: space-between; gap: 16px; align-items: center; flex-wrap: wrap; }
        .form-header h1 { margin: 0; font-size: 30px; font-weight: 800; }
        .form-header p { margin: 8px 0 0; color: rgba(255,255,255,0.9); }
        .form-body { padding: 30px; }
        .form-label { font-weight: 700; color: #334155; margin-bottom: 8px; }
        .form-control { border-radius: 14px; border: 1px solid #dbe4ee; min-height: 50px; box-shadow: none !important; }
        textarea.form-control { min-height: 110px; }
        .form-control:focus { border-color: #0077b6; }
        .btn-save { background: linear-gradient(135deg, #0077b6, #0096c7); color: #fff; border: none; border-radius: 14px; min-height: 50px; padding: 0 24px; font-weight: 800; }
        .btn-back { background: #e2e8f0; color: #0f172a; border-radius: 14px; min-height: 50px; padding: 0 24px; text-decoration: none; display: inline-flex; align-items: center; font-weight: 800; }
        .header-link { color: #fff; border: 1px solid rgba(255,255,255,0.5); border-radius: 14px; padding: 11px 18px; text-decoration: none; font-weight: 800; }
        .header-link:hover { color: #fff; background: rgba(255,255,255,0.14); }
        @media (max-width: 991.98px) { .main-content { margin-left: 0; padding: 20px; } .form-header h1 { font-size: 24px; } .form-body { padding: 22px; } }
    </style>
</head>
<body>
    @include('partials.partner-sidebar')

    <main class="main-content">
        <div class="form-card">
            <div class="form-header">
                <div>
                    <h1>Create Customer</h1>
                    <p>This customer will be attached to your partner account.</p>
                </div>
                <a href="/partner/customers" class="header-link"><i class="fa-solid fa-users"></i> Customers</a>
            </div>

            <div class="form-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/partner/customers/create">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alternate Phone</label>
                            <input type="text" name="alternate_phone" class="form-control" value="{{ old('alternate_phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" value="{{ old('pincode') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="col-12 d-flex gap-3 justify-content-end flex-wrap">
                            <a href="/partner/dashboard" class="btn-back">Cancel</a>
                            <button type="submit" class="btn-save">Create Customer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
