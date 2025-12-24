

<div style="margin-bottom: 15px; text-align: left;">
    <a href="/students/create"
       style="
          display:inline-block;
          padding:8px 16px;
          background:black;
          color:white;
          text-decoration:none;
          font-size:15px;
          border-radius:4px;
          font-family:Arial, sans-serif;
       ">
       ADD STUDENT
    </a>
</div>


@if(session('success'))
    <p style="color:black; font-weight:bold;">{{ session('success') }}</p>
@endif


<table style="width:100%; border-collapse:collapse; font-family:Arial, sans-serif;">
    <thead style="background:#111827; color:white;">
        <tr>
            <th style="padding:8px; border:1px solid #ddd;">Name</th>
            <th style="padding:8px; border:1px solid #ddd;">Course</th>
            <th style="padding:8px; border:1px solid #ddd;">Email</th>
            <th style="padding:8px; border:1px solid #ddd;">Phone</th>
            <th style="padding:8px; border:1px solid #ddd;">City</th>
            <th style="padding:8px; border:1px solid #ddd;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            <tr>
                <td style="padding:8px; border:1px solid #ddd;">{{ $student->name }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $student->course }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $student->email }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $student->phone }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $student->city }}</td>
                <td style="padding:8px; border:1px solid #ddd;">
                    <div style="display:flex; gap:5px;">
                       
                        <a href="/students/{{ $student->id }}/edit" 
                           style="
                               display:inline-block;
                               padding:5px 12px;
                               background:#2563eb;
                               color:#ffffff;
                               text-decoration:none;
                               font-size:14px;
                               border-radius:4px;
                               font-family:Arial, sans-serif;
                               text-align:center;
                           ">
                           Edit
                        </a>
                        <br>
                        
                        <form action="/students/{{ $student->id }}" method="POST" style="display:inline-block; margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                style="
                                    padding:5px 12px;
                                    background:#dc2626;
                                    color:#ffffff;
                                    border:none;
                                    font-size:14px;
                                    border-radius:4px;
                                    font-family:Arial, sans-serif;
                                    cursor:pointer;
                                ">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
