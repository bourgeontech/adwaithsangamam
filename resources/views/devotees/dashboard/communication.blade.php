@extends('devotees.layouts.app')

@section('content') 


<div class="col-md-9"> 
<!-- Communication -->
<div id="messageContent">
    <h4>Send Message</h4>

    <div class="card p-4">
        <select class="form-select mb-3">
            <option>Group Message</option>
            <option>Individual</option>
        </select>

        <textarea class="form-control mb-3"
                  rows="4"
                  placeholder="Type your message"></textarea>

        <button class="btn btn-primary">Send</button>
    </div>
</div>

</div>
@endsection