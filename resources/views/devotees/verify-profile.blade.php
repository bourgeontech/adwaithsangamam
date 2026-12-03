<h2>✅ Devotee Verified</h2>

<p><strong>Name:</strong> {{ $devotee->name }}</p>
<p><strong>ID:</strong> {{ $devotee->unique_number }}</p>
<p><strong>Mobile:</strong> {{ $devotee->mobile }}</p>
<p><strong>Attending:</strong> {{ $devotee->attending_for }}</p>

<img src="{{ asset($devotee->photo) }}" width="150">