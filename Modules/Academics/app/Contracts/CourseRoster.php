<?php

namespace Modules\Academics\Contracts;

/** Courses, sections, and who takes what, for modules that work with classes. */
interface CourseRoster
{
    /**
     * Courses of a semester: those in the study plan and those students are registered in. Keyed by course ID.
     *
     * @return array<int, object{id: int, code: string, title: string}>
     */
    public function semesterCourses(int $sessionProgramId, int $semester): array;

    /**
     * Courses keyed by ID, including deleted courses.
     *
     * @param  array<int, int>  $courseIds
     * @return array<int, object{id: int, code: string, title: string}>
     */
    public function courses(array $courseIds): array;

    /** @return array<int, string> Section names keyed by ID. */
    public function sections(int $sessionProgramId): array;

    /**
     * @param  array<int, int>  $sectionIds
     * @return array<int, string>
     */
    public function sectionNames(array $sectionIds): array;

    /**
     * Course registrations, without dropped courses, keyed by course registration ID.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, object{id: int, registration_id: int, course_id: int, credit_hours: int, student_semester_id: int, semester_number: int, section_id: ?int, started_on: string, ended_on: ?string}>
     */
    public function registeredCourses(array $registrationIds, ?int $courseId = null, ?int $semester = null): array;
}
