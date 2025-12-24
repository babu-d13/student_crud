
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    >

    <style>
        table.form-table {
            border-collapse: separate;
            border-spacing: 20px 15px;
        }

        table.form-table td {
            border: none;
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Student Registration</a>
        </div>
    </nav>

    <br>

    <div class="container">
        <form action="/students" method="post">
            @csrf
            <table class="form-table w-100">
                <tbody>

                    <tr>
                        <td class="fw-bold">Name</td>
                        <td>
                            <input type="text" class="form-control" name="name" required>
                        </td>

                        <td class="fw-bold">Course</td>
                        <td>
                            <input type="text" class="form-control" name="course" required>
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold">Email</td>
                        <td>
                            <input type="email" class="form-control" name="email" required>
                        </td>

                        <td class="fw-bold">Phone</td>
                        <td>
                            <input type="text" class="form-control" name="phone" required>
                        </td>
                    </tr>

                    
                        <td class="fw-bold">City</td>
                        <td>
                            <input type="text" class="form-control" name="city" required>
                        </td>

                        
                    

                    <tr>
                        <td colspan="4" class="text-center pt-4">
                            <button type="submit" class="btn btn-primary px-5">
                                Submit
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </form>
    </div>

</body>
</html>
