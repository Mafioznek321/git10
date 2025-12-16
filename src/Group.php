<?php

namespace Mafioznek\Git10;

use Mafioznek\Git10\Student;

class Group
{
    public string $groupName;
    public array $students = [];

    public function __construct(string $groupName)
    {
        $this->groupName = $groupName;
    }
    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }
    public function getGroupAverage(): float
    {
        if (empty($this->students)) {
            return 0;
        }
        $count = 0;
        $total = 0;
        foreach ($this->students as $student) {
            $total += $student->getAverage();
            $count++;
        }
        return $count ? $total / $count : 0;
    }
    public function getBestStudent(): ?Student
    {
        if (empty($this->students)) {
            return null;
        }
        $bestStudent = null;
        $bestAverage = -1;
        foreach ($this->students as $student) {
            $avg = $student->getAverage();
            if ($avg > $bestAverage) {
                $bestAverage = $avg;
                $bestStudent = $student;
            }
        }
        return $bestStudent;
    }
}