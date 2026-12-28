<?php

// Permisos que exige cada ruta protegida; basta con tener uno de la lista.
// Los administradores siempre pasan. Una ruta que no esté aquí queda solo para administradores.
// [] = cualquier usuario con sesión.

$payments = ['add_payments', 'manage_payments'];
$subjectLists = ['manage_subjects', 'manage_carrers', 'add_payments', 'manage_payments'];

return [
    // Sesión
    '/auth/microsoft/reauth' => [],

    // Inicio
    '/dashboard/getSummary' => ['view_calendar'],
    '/dashboard/getEvents' => ['view_calendar'],

    // Admisiones
    '/admission/getAllNewAdmissions' => ['view_students', 'approve_admissions'],
    '/admission/approveAdmission' => ['approve_admissions'],
    '/admission/deleteAdmission' => ['approve_admissions'],

    // Carreras
    '/carreer/getCarreerById' => ['manage_carrers'],
    '/carreer/getAllCarreers' => ['manage_carrers'],
    '/carreer/addCarreer' => ['manage_carrers'],
    '/carreer/updateCarreer' => ['manage_carrers'],
    '/carreer/deleteCarreerById' => ['manage_carrers'],
    '/carreer/modal/careerEdit' => ['manage_carrers'],
    '/carreer/modal/careersSubjects' => ['manage_carrers'],

    // Grupos
    '/group/getGroupById' => ['manage_groups'],
    '/group/getAllGroups' => ['manage_groups'],
    '/group/addGroup' => ['add_groups'],
    '/group/updateGroup' => ['edit_groups'],
    '/group/deleteGroupById' => ['delete_groups'],
    '/group/getStudentsByGroupId' => ['manage_groups'],
    '/group/addStudentToGroup' => ['manage_groups', 'edit_groups'],
    '/group/removeStudentFromGroup' => ['manage_groups', 'edit_groups'],
    '/group/getCarreersForGroupCreation' => ['manage_groups', 'add_groups', 'edit_groups'],
    '/group/getDuplicateStudents' => ['manage_groups', 'edit_groups'],
    '/group/getStudentDuplicateGroups' => ['manage_groups', 'edit_groups'],
    '/group/resolveDuplicate' => ['manage_groups', 'edit_groups'],
    '/group/modal/groupDuplicates' => ['manage_groups', 'edit_groups'],
    '/api/getNoGroupStudentsList' => ['manage_groups', 'edit_groups'],
    '/api/getGroupCareer' => ['manage_groups', 'add_payments'],
    '/api/getGroupSchedules' => ['manage_groups'],
    '/api/addSchedule' => ['manage_groups', 'edit_groups'],
    '/api/modal/groupsEdit' => ['edit_groups'],

    // Calificaciones
    '/api/getMakeOverDetails' => ['view_students', 'edit_students'],
    '/api/addMakeOverGrade' => ['edit_students'],
    '/api/modal/makeOverExam' => ['edit_students'],
    '/api/modal/viewMakeOver' => ['view_students', 'edit_students'],
    '/student/getStudentGrades' => ['view_students'],
    '/student/getSubjectNames' => ['view_students'],
    '/student/getChildSubjectNames' => ['view_students'],
    '/student/verifyStudentGroup' => ['view_students'],
    '/student/verifyStudentToken' => ['view_students'],
    '/student/addStudentGrade' => ['edit_students'],

    // Pagos
    '/payment/getPaymentHistory' => $payments,
    '/payment/getPaymentById' => $payments,
    '/payment/verifyTaxData' => $payments,
    '/payment/verifyMonthlyPayment' => $payments,
    '/payment/checkIfPaymentMade' => $payments,
    '/payment/verifyPassword' => $payments,
    '/payment/addPayment' => ['add_payments'],
    '/payment/sendPaymentReceipt' => $payments,
    '/payment/sendPaymentByEmail' => $payments,
    '/payment/updatePayment' => ['manage_payments'],
    '/payment/deletePaymentById' => ['manage_payments'],
    '/payment/cancelPaymentById' => ['manage_payments'],
    '/payment/savePaymentDays' => ['manage_payments'],
    '/payment/modal/paymentAmount' => $payments,
    '/payment/modal/paymentHistory' => $payments,
    '/payment/modal/paymentEdit' => $payments,
    '/payment/modal/cancelReceipt' => $payments,

    // Horas prácticas
    '/api/getEventDetails' => ['view_calendar'],
    '/api/modal/eventDetails' => ['view_calendar'],
    '/api/getStudentsHours' => ['view_calendar'],
    '/api/getStudentlHoursData' => ['view_calendar'],
    '/api/modal/seeTotal' => ['view_calendar'],
    '/api/modal/addEvent' => ['edit_calendar'],
    '/api/addEvent' => ['edit_calendar'],
    '/api/confirmHours' => ['edit_calendar'],
    '/api/deleteEvent' => ['delete_calendar'],
    '/api/modal/addHours' => ['edit_practical_hours'],
    '/api/addStudentHours' => ['edit_practical_hours'],
    '/api/deleteHour' => ['delete_practical_hours'],

    // Alumnos
    '/student/getStudentById' => ['view_students'],
    '/student/getAllStudents' => ['list_students', ...$payments],
    '/student/getStudentsNames' => ['list_students', ...$payments],
    '/api/getStudentsListSelect' => ['list_students', 'edit_calendar'],
    '/student/getStudentName' => ['view_students', 'view_calendar'],
    '/api/getStudentName' => ['view_students', 'view_calendar'],
    '/student/getGroupNames' => ['view_students'],
    '/student/addStudent' => ['edit_students'],
    '/student/updateStudent' => ['edit_students'],
    '/student/addStudentToGroup' => ['edit_students'],
    '/api/updateStatus' => ['edit_students'],
    '/api/modal/studentStatus' => ['edit_students'],
    '/student/modal/studentEdit' => ['edit_students'],
    '/student/deleteStudentById' => ['delete_students'],

    // Usuarios de alumnos
    '/student/findMicrosoftUser' => ['manage_students_users', 'edit_students'],
    '/student/verifyStudentUser' => ['manage_students_users', 'edit_students'],
    '/student/getAllStudentsUsers' => ['manage_students_users'],
    '/student/getStudentsMicrosoftUsers' => ['manage_students_users'],
    '/student/addStudentUser' => ['manage_students_users'],
    '/student/updateStudentUser' => ['manage_students_users'],
    '/student/desactivateStudentUser' => ['manage_students_users'],
    '/student/reactivateStudentUser' => ['manage_students_users'],
    '/student/assignMicrosoftUserToStudent' => ['manage_students_users'],
    '/student/modal/studentUserAdd' => ['manage_students_users'],
    '/student/modal/studentUserEdit' => ['manage_students_users'],
    '/student/modal/microsoftUser' => ['manage_students_users'],

    // Materias
    '/subject/getSubjectById' => ['manage_subjects'],
    '/subject/getAllSubjects' => ['manage_subjects'],
    '/subject/addSubject' => ['manage_subjects'],
    '/subject/updateSubject' => ['manage_subjects'],
    '/subject/deleteSubjectById' => ['manage_subjects'],
    '/subject/getChildSubjectFindById' => ['manage_subjects'],
    '/subject/addSubjectChild' => ['manage_subjects'],
    '/subject/updateSubjectChild' => ['manage_subjects'],
    '/subject/deleteSubjectChildById' => ['manage_subjects'],
    '/subject/modal/subjectEdit' => ['manage_subjects'],
    '/subject/modal/subjectChildAdd' => ['manage_subjects'],
    '/subject/modal/subjectChildDetails' => ['manage_subjects'],
    '/api/getSubjectsListSelect' => $subjectLists,
    '/api/getChildSubject' => $subjectLists,
    '/api/subjectsListTable' => ['manage_subjects', 'manage_carrers'],
    '/api/addSubjectCareer' => ['manage_subjects', 'manage_carrers'],

    // Profesores
    '/teacher/getTeacherById' => ['manage_teachers'],
    '/teacher/getAllTeachers' => ['manage_teachers'],
    '/teacher/addTeacher' => ['manage_teachers'],
    '/teacher/updateTeacher' => ['manage_teachers'],
    '/teacher/deleteTeacherById' => ['delete_teachers'],
    '/teacher/getAllTeachersUsers' => ['manage_teachers'],
    '/teacher/addTeacherUser' => ['manage_teachers'],
    '/teacher/updateTeacherUserData' => ['manage_teachers'],
    '/teacher/verifyTeacherByUser' => ['manage_teachers'],
    '/teacher/desactivateTeacherUser' => ['manage_teachers'],
    '/teacher/reactivateTeacherUser' => ['manage_teachers'],
    '/teacher/modal/teacherEdit' => ['manage_teachers'],
    '/teacher/modal/teacherUserAdd' => ['manage_teachers'],
    '/teacher/modal/teacherUserEdit' => ['manage_teachers'],
];
