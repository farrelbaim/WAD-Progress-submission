<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        form { max-width: 550px; background: white; padding: 25px; border-radius: 8px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        button { background: #2563eb; color: white; padding: 12px 20px; border: none; margin-top: 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Booking #{{ $booking->id }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Package</label>
        <select name="package" required>
            @foreach (['Self-Drive', 'All-In', 'Out of Town'] as $package)
                <option value="{{ $package }}" @selected(old('package', $booking->package) == $package)>
                    {{ $package }}
                </option>
            @endforeach
        </select>

        <label>Customer Name</label>
        <input type="text" name="name" value="{{ old('name', $booking->name) }}" required>

        <label>Phone Number</label>
        <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" required>

        <label>Rental Date</label>
        <input type="date" name="rental_date" value="{{ old('rental_date', $booking->rental_date->format('Y-m-d')) }}" required>

        <label>Duration (Days)</label>
        <input type="number" name="duration" min="1" value="{{ old('duration', $booking->duration) }}" required>

        <label>Pickup Location</label>
        <input type="text" name="pickup_location" value="{{ old('pickup_location', $booking->pickup_location) }}" required>

        <label>Special Request</label>
        <textarea name="special_request">{{ old('special_request', $booking->special_request) }}</textarea>

        <button type="submit">Update Booking</button>
    </form>

    <p><a href="{{ route('bookings.index') }}">Back to Booking List</a></p>
</body>
</html>
