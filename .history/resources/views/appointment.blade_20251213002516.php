<x-app-layout>





    <!-- Your page content goes here -->

    <h1>Appointment Page</h1>

@if(isset($service))
    <p>You selected the service: <strong>{{ $service }}</strong></p>
@else
    <p>No service selected.</p>
@endif
</x-app-layout>