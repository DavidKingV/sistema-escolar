const esc = (value) => $.fn.dataTable.util.escapeHtml(value ?? "");
const plain = $.fn.dataTable.render.text();

// Tabla que se llena con una ruta que responde { success, message, data, permissions }.
function apiTable(selector, path, columns, { data, onLoad } = {}) {
  return $(selector).DataTable({
    processing: true,
    ajax: {
      url: `${BASE_URL}${path}`,
      type: "GET",
      data,
      dataSrc: function (response) {
        if (!response.success) {
          Swal.fire({ icon: "error", title: "Error", text: response.message });
          return [];
        }
        onLoad?.(response);
        return response.data;
      },
    },
    columns,
  });
}

// Celda con un dato principal y otro secundario debajo; se puede buscar por los dos.
const twoLines = (main, sub) => ({
  data: null,
  render: (_data, type, row) =>
    type === "display"
      ? `<span class="id">${esc(main(row))}</span>${sub(row) ? `<span class="sub">${esc(sub(row))}</span>` : ""}`
      : `${main(row) ?? ""} ${sub(row) ?? ""}`,
});

const badge = (text, color) => `<span class="badge text-bg-${color}">${esc(text)}</span>`;

const iconButton = (className, icon, label, attributes = "") =>
  `<button type="button" class="btn btn-circle ${className}" title="${label}" aria-label="${label}" ${attributes}><i class="bi bi-${icon}"></i></button>`;

const actions = (render) => ({
  data: null,
  className: "text-end",
  render: (_data, _type, row) => render(row),
});

const actionsMenu = (items) => `
  <div class="dropdown">
    <button class="btn btn-circle" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="Acciones">
      <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">${items.map((item) => `<li>${item}</li>`).join("")}</ul>
  </div>`;

const menuItem = (className, icon, label, attributes = "") =>
  `<button type="button" class="dropdown-item ${className}" ${attributes}><i class="bi bi-${icon}"></i> ${label}</button>`;

const userStatus = {
  data: "status",
  render: (status) => (status === "Activo" ? badge("Activo", "success") : badge(status || "Sin usuario", "secondary")),
};

const STUDENT_STATUS = {
  1: ["Activo", "success", "Activos"],
  2: ["Baja temporal", "warning", "Baja temporal"],
  3: ["Inactivo", "danger", "Inactivos"],
  4: ["Egresado", "primary", "Egresados"],
};

function initializeStudentDataTable() {
  if (!$("#studentTable").length) return;

  let canManageStudents = false;
  let filter = 0;

  $.fn.dataTable.ext.search.push(
    (settings, _data, _index, row) =>
      settings.nTable.id !== "studentTable" || !filter || Number(row.academicalStatus) === filter,
  );

  const table = apiTable(
    "#studentTable",
    "/student/getAllStudents",
    [
      twoLines((row) => row.name, (row) => row.no_control),
      {
        data: null,
        className: "d-none d-md-table-cell",
        render: (_data, type, row) => {
          if (!row.group_key) return type === "display" ? '<span class="text-muted">Sin grupo asignado</span>' : "Sin grupo asignado";
          return type === "display"
            ? `${esc(row.group_name)}<span class="sub">Grupo ${esc(row.group_key)}</span>`
            : `${row.group_name} ${row.group_key}`;
        },
      },
      { data: "phone", className: "d-none d-lg-table-cell", render: plain },
      {
        data: "academicalStatus",
        render: (data, type, row) => {
          const [label, color] = STUDENT_STATUS[data] ?? [data ?? "Sin estatus", "secondary"];
          if (type !== "display") return label;
          return `<button type="button" class="badge text-bg-${color}" title="Cambiar estatus" data-id="${row.studentId}" data-name="${esc(row.name)}" data-status="${esc(data)}">${esc(label)}</button>`;
        },
      },
      actions((row) =>
        !canManageStudents
          ? ""
          : actionsMenu([
              menuItem("GradeStudent", "journal-check", "Añadir calificaciones", `data-encode="${esc(row.encodeJWT)}" data-student="${row.studentId}"`),
              menuItem("editStudent", "pencil", "Editar", `data-id="${row.studentId}" data-bs-toggle="modal" data-bs-target="#StutentEditModal"`),
              '<hr class="dropdown-divider">',
              menuItem("deleteStudent danger", "trash", "Eliminar", `data-id="${row.studentId}"`),
            ]),
      ),
    ],
    {
      onLoad: ({ data, permissions }) => {
        canManageStudents = permissions.canManageStudents;
        renderSummary(data);
      },
    },
  );

  const renderSummary = (rows) => {
    const count = (status) => rows.filter((row) => !status || Number(row.academicalStatus) === status).length;
    $("#totalLine").text(`${rows.length} registrados, ${rows.filter((row) => !row.group_key).length} sin grupo asignado`);
    $("#statusTabs").html(
      [0, 1, 2, 3, 4]
        .map((status) => `<button type="button" data-status="${status}" aria-pressed="${status === filter}">${status ? STUDENT_STATUS[status][2] : "Todos"} <span class="num">${count(status)}</span></button>`)
        .join(""),
    );
  };

  $("#statusTabs").on("click", "button", function () {
    filter = Number(this.dataset.status);
    $("#statusTabs button").attr("aria-pressed", (_index) => _index === filter);
    table.draw();
  });
}

function initializeStudentPaymentDataTable() {
  let canManageStudents = false;

  apiTable(
    "#studentPaymentTable",
    "/student/getAllStudents",
    [
      twoLines((row) => row.name, (row) => row.no_control),
      { data: "group_key", className: "d-none d-sm-table-cell", defaultContent: "No asignado", render: plain },
      actions((row) =>
        canManageStudents
          ? `<button type="button" data-id="${row.studentId}" data-name="${esc(row.name)}" class="btn btn-secondary btn-sm viewPayments" data-bs-toggle="modal" data-bs-target="#studentPaymentsModal">Ver pagos</button>`
          : "",
      ),
    ],
    { onLoad: ({ permissions }) => { canManageStudents = permissions.canManageStudents; } },
  );
}

function initializeStudentsUsersTable() {
  apiTable("#studentsUsersTable", "/student/getAllStudentsUsers", [
    { data: "name", className: "id", render: plain },
    { data: "user", className: "d-none d-sm-table-cell", defaultContent: "No asignado", render: plain },
    userStatus,
    actions((row) => {
      const id = `data-id="${row.id}"`;
      if (row.status === "Activo") {
        return (
          iconButton("editStudentUser", "pencil", "Editar usuario", `${id} data-name="${esc(row.name)}" data-user="${esc(row.user)}" data-bs-toggle="modal" data-bs-target="#StutentUserEditModal"`) +
          iconButton("btn-danger desactivateStudentUser", "person-dash", "Desactivar usuario", id)
        );
      }
      if (row.status === "Inactivo") return iconButton("reactivateStudentUser", "arrow-clockwise", "Reactivar usuario", id);
      return iconButton("addUserStudents", "person-plus", "Crear usuario", `${id} data-name="${esc(row.name)}" data-bs-toggle="modal" data-bs-target="#StutentUserModal"`);
    }),
    actions((row) => `<button type="button" data-id="${row.id}" data-name="${esc(row.name)}" class="btn btn-secondary btn-sm toMicrosoft" data-bs-toggle="modal" data-bs-target="#toMicrosoftModal">Asociar cuenta</button>`),
  ]);
}

function initializeStudentsMicrosoftUsersTable() {
  apiTable("#studentsMicrosoftUsersTable", "/student/getStudentsMicrosoftUsers", [
    { data: "id", className: "d-none d-sm-table-cell", render: plain },
    { data: "name", className: "id", render: plain },
    { data: "email", className: "d-none d-sm-table-cell", defaultContent: "No asignado", render: plain },
    { data: null, render: () => badge("Activo", "success") },
  ]);
}

function initializeStudentGrades(studentId) {
  return apiTable(
    "#gradesStudentTable",
    "/student/getStudentGrades",
    [
      { data: "grade_id", render: plain },
      twoLines((row) => row.subject_name, (row) => row.subject_child_name),
      { data: "continuous_grade", className: "text-end", render: plain },
      { data: "exam_grade", className: "text-end", render: plain },
      {
        data: "final_grade",
        className: "text-end",
        render: (grade, _type, row) => {
          if (grade > 0 && grade < 5.99) {
            return `<button type="button" class="badge text-bg-danger studentGrade" title="Registrar recursamiento" data-grade="${row.grade_id}" data-subject="${row.subject_id}" data-subjectname="${esc(row.subject_name)}" data-subjectchild="${row.subject_child_id}" data-subjectchildname="${esc(row.subject_child_name)}">${esc(grade)}</button>`;
          }
          if (grade >= 6 && grade <= 7.99) return badge(grade, "warning");
          if (grade >= 8 && grade <= 10) return badge(grade, "success");
          return badge("No asignada", "secondary");
        },
      },
      {
        data: null,
        render: (_data, _type, row) => {
          if (row.makeOverId == null && row.makeOverIdChild == null) return '<span class="text-muted">No</span>';
          return `<button type="button" class="badge text-bg-primary ${row.makeOverId != null ? "mekeOver" : "makeOverChild"}" title="Ver recursamiento" data-makeoverid="${row.makeOverId}" data-makeoverchildid="${row.makeOverIdChild}">Recursamiento</button>`;
        },
      },
      { data: "update_at", render: plain },
    ],
    { data: { studentId } },
  );
}

function initializeTeachersDataTable() {
  apiTable("#teachersTable", "/teacher/getAllTeachers", [
    { data: "name", className: "id", render: plain },
    { data: "phone", className: "d-none d-sm-table-cell", render: plain },
    { data: "email", className: "d-none d-md-table-cell", render: plain },
    actions(
      (row) =>
        iconButton("editTeacher", "pencil", "Editar", `data-id="${row.id}" data-name="${esc(row.name)}" data-bs-toggle="modal" data-bs-target="#TeacherEditModal"`) +
        iconButton("btn-danger deleteTeacherById", "trash", "Eliminar", `data-id="${row.id}"`),
    ),
  ]);
}

function initializeTeachersUsersTable() {
  apiTable("#teacherUsersTable", "/teacher/getAllTeachersUsers", [
    { data: "name", className: "id", render: plain },
    { data: "user", defaultContent: "No asignado", render: plain },
    userStatus,
    actions((row) => {
      const id = `data-id="${row.id}"`;
      if (row.status === "Activo") {
        return (
          iconButton("editTeacherUser", "pencil", "Editar usuario", `${id} data-name="${esc(row.name)}" data-user="${esc(row.user)}" data-bs-toggle="modal" data-bs-target="#TeacherUserEditModal"`) +
          iconButton("btn-danger desactivateTeacherUser", "person-dash", "Desactivar usuario", id)
        );
      }
      if (row.status === "Inactivo") return iconButton("reactivateTeacherUser", "arrow-clockwise", "Reactivar usuario", id);
      return iconButton("addUserTeachers", "person-plus", "Crear usuario", `${id} data-name="${esc(row.name)}" data-bs-toggle="modal" data-bs-target="#teacherUserModal"`);
    }),
  ]);
}

function initializeCarreersDataTable() {
  apiTable("#carreersTable", "/carreer/getAllCarreers", [
    { data: "nombre", className: "id", render: plain },
    { data: "area", className: "d-none d-md-table-cell", render: plain },
    { data: "subarea", className: "d-none d-md-table-cell", render: plain },
    {
      data: null,
      render: (_data, _type, row) =>
        `<button type="button" data-id="${row.id}" class="btn btn-secondary btn-sm subjectsCarreer" data-bs-toggle="modal" data-bs-target="#subjectsModal">Materias</button>`,
    },
    actions(
      (row) =>
        iconButton("editCarreer", "pencil", "Editar", `data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#CareerEditModal"`) +
        iconButton("btn-danger deleteCarreerById", "trash", "Eliminar", `data-id="${row.id}"`),
    ),
  ]);
}

function initializeGroupsDataTable() {
  let canManageGroups = false;

  apiTable(
    "#groupsTable",
    "/group/getAllGroups",
    [
      twoLines((row) => row.name, (row) => row.clave),
      { data: "nombre_carrera", className: "d-none d-md-table-cell", render: plain },
      {
        data: "members",
        render: (members, _type, row) => `<a href="#" class="groupDetails" data-id="${row.id}">${Number(members)} ${Number(members) === 1 ? "alumno" : "alumnos"}</a>`,
      },
      actions((row) =>
        !canManageGroups
          ? ""
          : actionsMenu([
              menuItem("groupSchedules", "calendar3", "Horarios", `data-id="${row.id}"`),
              menuItem("groupDetails", "eye", "Detalles", `data-id="${row.id}"`),
              menuItem("editGroup", "pencil", "Editar", `data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#GroupsEditModal"`),
              '<hr class="dropdown-divider">',
              menuItem("deleteGroupById danger", "trash", "Eliminar", `data-id="${row.id}"`),
            ]),
      ),
    ],
    { onLoad: ({ permissions }) => { canManageGroups = permissions.canManageGroups; } },
  );
}

function initializeGroupsStudentsDataTable(groupId) {
  apiTable(
    "#groupStudentsTable",
    "/group/getStudentsByGroupId",
    [
      { data: "student_id", render: plain },
      { data: "student_name", className: "id", render: plain },
      actions((row) => iconButton("btn-danger deleteGroupStudent", "person-dash", "Quitar del grupo", `data-id="${row.student_id}" data-group="${row.group_id}"`)),
    ],
    { data: { groupId } },
  );
}

function initializeSubjectsDataTable() {
  apiTable("#subjectsTable", "/subject/getAllSubjects", [
    {
      data: null,
      render: (_data, type, row) => {
        if (type !== "display") return `${row.name} ${row.child ?? ""}`;
        const child = row.child === null
          ? ""
          : `<a href="#" class="sub subjectChildInfo" data-idFather="${row.id}" data-idChild="${row.id_child}" data-bs-toggle="modal" data-bs-target="#childSubjectsModal">${esc(row.child)}</a>`;
        return `<span class="id">${esc(row.name)}</span>${child}`;
      },
    },
    { data: "career", className: "d-none d-md-table-cell", render: (career) => esc(career) || '<span class="text-muted">Sin carrera</span>' },
    { data: "description", className: "d-none d-lg-table-cell", render: (description) => esc(description) || '<span class="text-muted">Sin descripción</span>' },
    actions(
      (row) =>
        iconButton("addChildSubject", "node-plus", "Agregar submateria", `data-id="${row.id}" data-name="${esc(row.name)}" data-carrerid="${row.id_carrer}" data-bs-toggle="modal" data-bs-target="#SubjectsChildAddModal"`) +
        iconButton("editSubject", "pencil", "Editar", `data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#SubjectsEditModal"`) +
        iconButton("btn-danger deleteSubjectById", "trash", "Eliminar", `data-id="${row.id}"`),
    ),
  ]);
}

function initializeDuplicatesDataTable() {
  apiTable("#duplicatesTable", "/group/getDuplicateStudents", [
    { data: "nombre", className: "id", render: plain },
    { data: "total_grupos", render: (total) => badge(`${total} grupos`, "warning") },
    actions((row) => `<button type="button" class="btn btn-secondary btn-sm btnResolveDuplicate" data-student-id="${row.id}" data-student-name="${esc(row.nombre)}" data-bs-toggle="modal" data-bs-target="#duplicatesModal">Resolver</button>`),
  ]);
}

export {
  initializeStudentDataTable,
  initializeStudentPaymentDataTable,
  initializeStudentsUsersTable,
  initializeStudentsMicrosoftUsersTable,
  initializeTeachersDataTable,
  initializeTeachersUsersTable,
  initializeCarreersDataTable,
  initializeGroupsDataTable,
  initializeGroupsStudentsDataTable,
  initializeSubjectsDataTable,
  initializeStudentGrades,
  initializeDuplicatesDataTable,
};
