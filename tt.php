<?php

require_once (__DIR__.'/vendor/autoload.php');

use Mafioznek\Git10\Student;
use Mafioznek\Git10\Group;

function printStudentInfo(Student $student): void
{
  echo "Студент: {$student->firstName} {$student->lastName}, 
   Средний балл: " . round($student->getAverage(), 2) . "\n";
}
function printGroupInfo(Group $group): void
{
  echo "Группы: " . $group->groupName;
  echo "Количество студентов: " . count($group->students);
  echo "Общий средний балл группы: " . round($group->getGroupAverage(), 2);
}
function readStudentInfo(): ?Student
{
  $firstName = readline("Введите имя студента: ");
  if (empty($firstName)) {
    return null;
  }
  $lastName = readline("Введите фамилию студента: ");
  return new Student($firstName, $lastName);
}

function readGrades(Student $student): void
{
  while (true) {
    $grade = readline("Введите оценку для " . $student->firstName . " " . $student->lastName . " (или оставьте пустым): ");
    if (empty($grade)) {
      break;
    }
    $grade = (int) $grade;
    if ($grade >= 1 && $grade <= 5) {
      $student->addGrade($grade);
    } else {
      echo "Некорректная оценка. Введите число от 1 до 5.";
    }
  }
}

$groupName = readline("Введите название группы: ");
$group = new Group($groupName);

while (true) {
  $student = readStudentInfo();
  if (!$student) {
    break;
  }
  readGrades($student);
  $group->addStudent($student);
}

echo "Список студентов";
foreach ($group->students as $student) {
  printStudentInfo($student);
}

echo "Список группы";
printGroupInfo($group);

$bestStudent = $group->getBestStudent();
if ($bestStudent) {
  echo "Лучший студент в группе: " . $bestStudent->firstName . " " . $bestStudent->lastName;
} else {
  echo "В группе нет студентов.";
}