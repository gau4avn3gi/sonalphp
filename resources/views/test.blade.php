<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
</head>
<h1>Test Form</h1>
<body>
<form action="" method="post" action="{{ route('test.store') }}">
    @csrf
    <label>First Name</label>
    <input type="text" name="fname">
    <br>
    <br>
    <label>Last Name</label>
    <input type="text" name="lname">
     <br>
     <br>
    <label>Email</label>
    <input type="email" name="email">
    <br>
    <br>

    <label>State</label>
    <select name="state" id="state" required>
        <option value="">--Select--</option>
            @foreach ($state as $row)
                <option value="{{ $row->state_id }}">
                    {{ $row->state_name . ' (' . $row->state_id . ')' }}</option>
            @endforeach
    </select>
    <br><br>
    <label>City</label>
    <select name="city" id="city" required>
        <option value="">--Select--</option>
                <option value="">---</option>
    </select>
    <br><br>

<button type="submit">Submit</button>
</form>
</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {
            $('#state').on('change', get_city_list);

        });
    function get_city_list() {
            var obj = $(this);
            var state = obj.val();
            // alert(state);
            if (state > 0) {
                $.ajax({
                    type: 'GET',
                    url: '/get_city',
                    data: '_token = <?php echo csrf_token(); ?>&state=' + state,

                    success: function(data) {
                        if (data != '') {
                            $('#city').html(data);


                        }
                    }
                });
            }
        }
</script>
