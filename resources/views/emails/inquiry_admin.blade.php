<!DOCTYPE html>
<html>
<head>
    <title>New Inquiry Received</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #2c3e50;">New Inquiry Received</h2>

        <p style="font-size: 16px; color: #333;">A new travel inquiry has been submitted with the following details:</p>

          
    <ul>
        <li><strong>Full Name:</strong> {{ $data['full_name'] }}</li>
        <li><strong>Email:</strong> {{ $data['email'] }}</li>
        <li><strong>Phone:</strong> {{ $data['phone'] }}</li>
        <li><strong>Location:</strong> {{ $data['location'] }}</li>
        <li><strong>Destination:</strong> {{ $data['destination'] }}</li>
        <li><strong>Purpose:</strong> {{ implode(', ', $data['purpose']) }}</li>
        <li><strong>Travel Dates:</strong> 
            {{ \Carbon\Carbon::parse($data['start_date'])->format('F d, Y') }} 
            to 
            {{ \Carbon\Carbon::parse($data['end_date'])->format('F d, Y') }}
        </li>
        <li><strong>Total Travelers:</strong> {{ $data['travelers'] }}</li>
        <li><strong>Traveler Breakdown:</strong>
            <ul>
                <li>Adults: {{ $data['traveler_counts']['adult'] ?? 0 }}</li>
                <li>Children: {{ $data['traveler_counts']['child'] ?? 0 }}</li>
                <li>Seniors: {{ $data['traveler_counts']['senior'] ?? 0 }}</li>
            </ul>
        </li>
        <li><strong>Accommodation Preference:</strong> {{ $data['accommodation'] }}</li>
        <li><strong>Services Requested:</strong> {{ implode(', ', $data['services']) }}</li>
        @if (!empty($data['medical']))
            <li><strong>Medical Details:</strong> {{ $data['medical'] }}</li>
        @endif
        <li><strong>Budget:</strong> {{ $data['budget'] }}</li>
        @if (!empty($data['comments']))
            <li><strong>Additional Comments:</strong> {{ $data['comments'] }}</li>
        @endif
        @if (!empty($data['referral']))
            <li><strong>How You Heard About Us:</strong> {{ $data['referral'] }}</li>
        @endif
        @if (!empty($data['social_platform']))
            <li><strong>Social Platform:</strong> {{ $data['social_platform'] }}</li>
        @endif
        @if (!empty($data['social_handle']))
            <li><strong>Social Handle:</strong> {{ $data['social_handle'] }}</li>
        @endif
    </ul>

        <p style="margin-top: 30px; font-size: 15px;">
            👉 <a href="{{ url('/reservationshow') }}" style="color: #3498db; text-decoration: none;">Click here to view the full inquiry</a>
        </p>
    </div>
</body>
</html>