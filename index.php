<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <h2 class="text-center mb-4 text-primary fw-bold">Student Report Portal</h2>
                
                <?php
                // 1. Data Setup: Multi-dimensional array holding 5 student records in English
                $students = [
                    [
                        "Name" => "Ahmed Ali",
                        "Grade" => "Grade 10",
                        "Subject" => "Mathematics",
                        "Marks" => 95
                    ],
                    [
                        "Name" => "Sarah Mohamed",
                        "Grade" => "Grade 11",
                        "Subject" => "Physics",
                        "Marks" => 88
                    ],
                    [
                        "Name" => "Omar Khaled",
                        "Grade" => "Grade 10",
                        "Subject" => "Chemistry",
                        "Marks" => 76
                    ],
                    [
                        "Name" => "Fatma Omar",
                        "Grade" => "Grade 12",
                        "Subject" => "English",
                        "Marks" => 92
                    ],
                    [
                        "Name" => "Mostafa Mahmoud",
                        "Grade" => "Grade 11",
                        "Subject" => "Biology",
                        "Marks" => 81
                    ]
                ];
                ?>

                <div class="table-responsive shadow-sm bg-white p-3 rounded">
                    <table class="table table-striped table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Grade</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // 2. Data Loop: foreach loop to access and display each student's record
                            foreach ($students as $student) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($student['Name']) . "</td>";
                                echo "<td>" . htmlspecialchars($student['Grade']) . "</td>";
                                echo "<td>" . htmlspecialchars($student['Subject']) . "</td>";
                                echo "<td class='fw-bold'>" . htmlspecialchars($student['Marks']) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>