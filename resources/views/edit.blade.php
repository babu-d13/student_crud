
<form action="/students/{{ $student->id }}" method="POST"  style="padding:8px; border:1px solid #ddd;
                               display:inline-block;
                               padding:5px 12px;
                               background:#ffffff;
                               color:black;
                               text-decoration:none;
                               font-size:14px;
                               border-radius:4px;
                               font-family:Arial, sans-serif;
                               text-align:center;
                           ">
    @csrf
    @method('PUT')

    NAME: <input type="text" style="background:grey ; color:white" name="name" value="{{ $student->name }}"><br><br>
    COURSE: <input type="text"  style="background:grey ; color:white" name="course" value="{{ $student->course }}"><br><br>
    EMAIL: <input type="email"  style="background:grey ; color:white" name="email" value="{{ $student->email }}"><br><br>
    PHONE: <input type="text"  style="background:grey ; color:white" name="phone" value="{{ $student->phone }}"><br><br>
    CITY: <input type="text"  style="background:grey ; color:white" name="city" value="{{ $student->city }}"><br>
    <br><button type="submit" style="background:#111827; color:white;"> UPDATE </button>
</form>
