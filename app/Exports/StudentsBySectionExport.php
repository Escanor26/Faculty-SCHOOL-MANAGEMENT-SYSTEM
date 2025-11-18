<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Schedule;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpWord\Style\Cell;
use Illuminate\Support\Collection;

class StudentsBySectionExport
{
    protected $teacherName;
    protected $sectionName;

    public function __construct($teacherName = null, $sectionName = null)
    {
        $this->teacherName = $teacherName;
        $this->sectionName = $sectionName;
    }

    // Export single section (existing method - enhanced)
    public function export()
    {
        $phpWord = new PhpWord();
        
        // Set default font
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Get masterlist data
        $masterlists = $this->getMasterlistData();
        
        if ($masterlists->isEmpty()) {
            // Create a section with "No data" message
            $section = $phpWord->addSection();
            $section->addText('No student data available for the requested section.', ['bold' => true, 'size' => 14]);
            return $this->generateWordDocument($phpWord);
        }

        // Create document section
        $section = $phpWord->addSection([
            'marginTop' => 1134, // 0.8 inch
            'marginBottom' => 1134,
            'marginLeft' => 1134,
            'marginRight' => 1134,
        ]);

        $this->createSectionMasterlist($section, $masterlists);

        return $this->generateWordDocument($phpWord);
    }

    // Export all sections for all teachers (Admin/Secretary function)
    public function exportAllSections()
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Get all masterlist data
        $allMasterlists = Student::select(
            'students.student_id',
            'students.fullname',
            'students.status',
            'schedules.Section as section',
            'schedules.Subject as subject',
            'users.name as teacher_name'
        )
        ->join('schedules', 'students.schedule_id', '=', 'schedules.id')
        ->join('users', 'schedules.user_id', '=', 'users.id')
        ->orderBy('users.name')
        ->orderBy('schedules.Section')
        ->orderBy('students.fullname')
        ->get();

        if ($allMasterlists->isEmpty()) {
            $section = $phpWord->addSection();
            $section->addText('No student data available.', ['bold' => true, 'size' => 14]);
            return $this->generateWordDocument($phpWord);
        }

        // Group by teacher
        $teacherGroups = $allMasterlists->groupBy('teacher_name');

        foreach ($teacherGroups as $teacherName => $teacherStudents) {
            $section = $phpWord->addSection([
                'marginTop' => 1134,
                'marginBottom' => 1134,
                'marginLeft' => 1134,
                'marginRight' => 1134,
            ]);

            // Teacher header
            $section->addText(
                'TEACHER: ' . strtoupper($teacherName), 
                ['bold' => true, 'size' => 16, 'color' => '2F5597'], 
                ['alignment' => 'center']
            );
            $section->addText(
                'Total Students: ' . $teacherStudents->count(),
                ['size' => 11, 'color' => '666666'],
                ['alignment' => 'center']
            );
            $section->addTextBreak(2);

            // Group by section within teacher
            $sectionGroups = $teacherStudents->groupBy('section');
            
            foreach ($sectionGroups as $sectionName => $sectionStudents) {
                $this->createSectionTable($section, $sectionStudents, $teacherName, $sectionName);
                $section->addTextBreak(1);
            }
        }

        return $this->generateWordDocument($phpWord);
    }

    // Export all sections for a specific teacher (Admin function)
    public function exportByTeacher($teacherName)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Get teacher's masterlist data
        $teacherMasterlists = Student::select(
            'students.student_id',
            'students.fullname',
            'students.status',
            'schedules.Section as section',
            'schedules.Subject as subject',
            'users.name as teacher_name'
        )
        ->join('schedules', 'students.schedule_id', '=', 'schedules.id')
        ->join('users', 'schedules.user_id', '=', 'users.id')
        ->where('users.name', $teacherName)
        ->orderBy('schedules.Section')
        ->orderBy('students.fullname')
        ->get();

        if ($teacherMasterlists->isEmpty()) {
            $section = $phpWord->addSection();
            $section->addText("No student data available for teacher: {$teacherName}", ['bold' => true, 'size' => 14]);
            return $this->generateWordDocument($phpWord);
        }

        $section = $phpWord->addSection([
            'marginTop' => 1134,
            'marginBottom' => 1134,
            'marginLeft' => 1134,
            'marginRight' => 1134,
        ]);

        // Teacher header
        $section->addText(
            'TEACHER MASTERLIST: ' . strtoupper($teacherName), 
            ['bold' => true, 'size' => 16], 
            ['alignment' => 'center']
        );
        $section->addText(
            'Total Students: ' . $teacherMasterlists->count(),
            ['size' => 11, 'color' => '666666'],
            ['alignment' => 'center']
        );
        $section->addText(
            "Generated on: " . now()->format('F d, Y h:i A'), 
            ['size' => 10],
            ['alignment' => 'center']
        );
        $section->addTextBreak(2);

        // Group by section
        $sectionGroups = $teacherMasterlists->groupBy('section');
        
        foreach ($sectionGroups as $sectionName => $sectionStudents) {
            $this->createSectionTable($section, $sectionStudents, $teacherName, $sectionName);
            if ($sectionName !== $sectionGroups->keys()->last()) {
                $section->addTextBreak(2);
            }
        }

        return $this->generateWordDocument($phpWord);
    }

    // Export faculty's own sections (Faculty function)
    public function exportFacultySections($facultyName)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Get faculty's masterlist data
        $facultyMasterlists = Student::select(
            'students.student_id',
            'students.fullname',
            'students.status',
            'schedules.Section as section',
            'schedules.Subject as subject',
            'users.name as teacher_name'
        )
        ->join('schedules', 'students.schedule_id', '=', 'schedules.id')
        ->join('users', 'schedules.user_id', '=', 'users.id')
        ->where('users.name', $facultyName)
        ->orderBy('schedules.Section')
        ->orderBy('students.fullname')
        ->get();

        if ($facultyMasterlists->isEmpty()) {
            $section = $phpWord->addSection();
            $section->addText('No student data available for your sections.', ['bold' => true, 'size' => 14]);
            return $this->generateWordDocument($phpWord);
        }

        $section = $phpWord->addSection([
            'marginTop' => 1134,
            'marginBottom' => 1134,
            'marginLeft' => 1134,
            'marginRight' => 1134,
        ]);

        // Faculty header
        $section->addText(
            'MY SECTIONS MASTERLIST', 
            ['bold' => true, 'size' => 16], 
            ['alignment' => 'center']
        );
        $section->addText(
            'Instructor: ' . $facultyName,
            ['bold' => true, 'size' => 12],
            ['alignment' => 'center']
        );
        $section->addText(
            'Total Students: ' . $facultyMasterlists->count(),
            ['size' => 11, 'color' => '666666'],
            ['alignment' => 'center']
        );
        $section->addText(
            "Generated on: " . now()->format('F d, Y h:i A'), 
            ['size' => 10],
            ['alignment' => 'center']
        );
        $section->addTextBreak(2);

        // Group by section
        $sectionGroups = $facultyMasterlists->groupBy('section');
        
        foreach ($sectionGroups as $sectionName => $sectionStudents) {
            $this->createSectionTable($section, $sectionStudents, $facultyName, $sectionName);
            if ($sectionName !== $sectionGroups->keys()->last()) {
                $section->addTextBreak(2);
            }
        }

        return $this->generateWordDocument($phpWord);
    }

    private function createSectionMasterlist($section, $masterlists)
    {
        // Get first record to extract teacher and section info
        $firstRecord = $masterlists->first();
        $teacherName = $firstRecord->teacher_name;
        $sectionName = $firstRecord->section;

        // Header
        $section->addText(
            'STUDENT MASTER LIST', 
            ['bold' => true, 'size' => 16], 
            ['alignment' => 'center']
        );
        $section->addTextBreak();
        
        $section->addText("Instructor: {$teacherName}", ['bold' => true, 'size' => 12]);
        $section->addText("Section: {$sectionName}", ['bold' => true, 'size' => 12, 'color' => '2F5597']);
        $section->addText("Total Students: " . $masterlists->count(), ['bold' => true, 'size' => 11, 'color' => '666666']);
        $section->addText("Generated on: " . now()->format('F d, Y h:i A'), ['size' => 10]);
        $section->addTextBreak(2);

        // Group by subject within the section
        $groupedBySubject = $masterlists->groupBy('subject');

        foreach ($groupedBySubject as $subjectName => $subjectStudents) {
            if ($groupedBySubject->count() > 1) {
                $section->addText(
                    "Subject: {$subjectName}", 
                    ['bold' => true, 'size' => 13, 'color' => '2F5597']
                );
                $section->addText(
                    "Students: " . $subjectStudents->count(),
                    ['size' => 10, 'color' => '666666']
                );
                $section->addTextBreak();
            }

            $this->createTable($section, $subjectStudents, $subjectName);

            if ($groupedBySubject->count() > 1 && $subjectName !== $groupedBySubject->keys()->last()) {
                $section->addTextBreak(2);
            }
        }

        // Footer
        $section->addTextBreak(2);
        $section->addText(
            '─────────────────────────────────────────────────────────', 
            ['size' => 10], 
            ['alignment' => 'center']
        );
        $section->addText(
            "Total Students in Section {$sectionName}: " . $masterlists->count(), 
            ['bold' => true, 'size' => 11], 
            ['alignment' => 'center']
        );
    }

    private function createSectionTable($section, $students, $teacherName, $sectionName)
    {
        // Section header
        $section->addText(
            "Section: {$sectionName}", 
            ['bold' => true, 'size' => 14, 'color' => '2F5597']
        );
        $section->addText(
            "Students: " . $students->count(),
            ['size' => 10, 'color' => '666666']
        );
        $section->addTextBreak();

        $subjectGroups = $students->groupBy('subject');
        
        foreach ($subjectGroups as $subjectName => $subjectStudents) {
            if ($subjectGroups->count() > 1) {
                $section->addText(
                    "Subject: {$subjectName}", 
                    ['bold' => true, 'size' => 12]
                );
            }

            $this->createTable($section, $subjectStudents, $subjectName);

            if ($subjectGroups->count() > 1 && $subjectName !== $subjectGroups->keys()->last()) {
                $section->addTextBreak(1);
            }
        }
    }

    private function createTable($section, $students, $subjectName)
    {
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80,
            'alignment' => 'center'
        ];

        $tableId = 'studentsTable_' . uniqid();
        $section->getPhpWord()->addTableStyle($tableId, $tableStyle);
        $table = $section->addTable($tableId);

        $table->addRow(500);
        $table->addCell(1500, ['bgColor' => 'E5E5E5'])->addText('No.', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2500, ['bgColor' => 'E5E5E5'])->addText('Student Number', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(4000, ['bgColor' => 'E5E5E5'])->addText('Full Name', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(2500, ['bgColor' => 'E5E5E5'])->addText('Subject', ['bold' => true], ['alignment' => 'center']);
        $table->addCell(1500, ['bgColor' => 'E5E5E5'])->addText('Status', ['bold' => true], ['alignment' => 'center']);

        $counter = 1;
        foreach ($students as $student) {
            $table->addRow(300);
            $table->addCell(1500)->addText($counter++, [], ['alignment' => 'center']);
            $table->addCell(2500)->addText($student->student_id, [], ['alignment' => 'center']);
            $table->addCell(4000)->addText($student->fullname, ['size' => 11]);
            $table->addCell(2500)->addText($student->subject, ['size' => 10], ['alignment' => 'center']);
            
            $statusColor = $student->status === 'Active' ? '008000' : 'FF0000';
            $table->addCell(1500)->addText(
                $student->status, 
                ['color' => $statusColor, 'bold' => true, 'size' => 10], 
                ['alignment' => 'center']
            );
        }
    }

    private function getMasterlistData()
    {
        $query = Student::select(
            'students.student_id',
            'students.fullname',
            'students.status',
            'schedules.Section as section',
            'schedules.Subject as subject',
            'users.name as teacher_name'
        )
        ->join('schedules', 'students.schedule_id', '=', 'schedules.id')
        ->join('users', 'schedules.user_id', '=', 'users.id');

        if ($this->teacherName) {
            $query->where('users.name', $this->teacherName);
        }

        if ($this->sectionName) {
            $query->where('schedules.Section', $this->sectionName);
        }

        return $query->orderBy('schedules.Subject')
                    ->orderBy('students.fullname')
                    ->get();
    }

    private function generateWordDocument($phpWord)
    {
        $sectionPart = $this->sectionName ? '_section_' . str_replace(' ', '_', $this->sectionName) : '';
        $teacherPart = $this->teacherName ? '_' . str_replace(' ', '_', $this->teacherName) : '';
        
        $tempFile = tempnam(sys_get_temp_dir(), 'student_masterlist' . $teacherPart . $sectionPart . '_') . '.docx';
        
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        return $tempFile;
    }

    public static function exportSection($teacherName = null, $sectionName = null)
    {
        $export = new self($teacherName, $sectionName);
        return $export->export();
    }

    public static function exportAllTeachersData()
    {
        $export = new self();
        return $export->exportAllSections();
    }

    public static function exportTeacherData($teacherName)
    {
        $export = new self();
        return $export->exportByTeacher($teacherName);
    }

    public static function exportFacultyData($facultyName)
    {
        $export = new self();
        return $export->exportFacultySections($facultyName);
    }
}