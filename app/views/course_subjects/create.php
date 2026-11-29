<?php
$selectedCourseId = (int) ($selectedCourseId ?? 0);
$selectedEstado = (int) ($selectedEstado ?? 1) === 0 ? 0 : 1;
$selectedSubjectIds = array_map('intval', $selectedSubjectIds ?? []);
$assignedByCourse = $assignedByCourse ?? [];

$coursesByLevel = [];
foreach ($courses as $course) {
    $coursesByLevel[$course['nivel'] ?? 'Otros'][] = $course;
}

$activeSubjects = array_values(array_filter(
    $subjects,
    static fn (array $subject): bool => (int) ($subject['estado'] ?? 0) === 1
));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="main-title mb-1">Asignar Materias a Curso</h1>
        <p class="text-muted mb-0">Seleccione un curso y marque una o varias materias para incorporarlas a su plan académico.</p>
    </div>
    <a href="<?= e(base_url('/cursos-materias')) ?>" class="btn btn-outline-secondary px-3 d-inline-flex align-items-center gap-2 rounded-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        <span>Volver al listado</span>
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div id="clientValidationAlert" class="alert alert-warning rounded-3 shadow-sm border-0 d-none align-items-center gap-2 mb-4" role="alert">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    <span id="clientValidationMessage" class="flex-grow-1"></span>
</div>

<?php if (empty($courses)): ?>
    <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-4">
        No hay cursos activos disponibles. Registre o active un curso primero en el módulo de Cursos.
    </div>
<?php endif; ?>

<div class="form-card-premium">
    <div class="form-card-accent-bar"></div>

    <form method="POST" action="<?= e(base_url('/cursos-materias/store')) ?>" id="courseSubjectsCreateForm">
        <?= csrf_field() ?>

        <div class="p-4">
            <!-- PASO 1: CURSO Y ESTADO -->
            <section class="form-section-panel">
                <div class="form-section-header">
                    <div class="form-section-icon icon-blue">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark-emphasis">1. Curso de Destino</h5>
                        <small class="text-muted">Seleccione el curso al que desea adicionar una o varias materias.</small>
                    </div>
                </div>

                <div class="row g-3 pb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-secondary" for="courseSelect">
                            Curso <span class="text-danger">*</span>
                        </label>
                        <select name="id_curso" id="courseSelect" class="form-select" required <?= empty($courses) ? 'disabled' : '' ?>>
                            <option value="">Seleccionar curso...</option>
                            <?php foreach ($coursesByLevel as $nivel => $levelCourses): ?>
                                <optgroup label="<?= e($nivel) ?>">
                                    <?php foreach ($levelCourses as $course): ?>
                                        <option value="<?= (int) $course['id_curso'] ?>" <?= $selectedCourseId === (int) $course['id_curso'] ? 'selected' : '' ?>>
                                            <?= e($course['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary" for="estadoSelect">
                            Estado inicial
                        </label>
                        <select name="estado" id="estadoSelect" class="form-select">
                            <option value="1" <?= $selectedEstado === 1 ? 'selected' : '' ?>>Activa</option>
                            <option value="0" <?= $selectedEstado === 0 ? 'selected' : '' ?>>Inactiva</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div id="courseStatusBanner" class="d-flex flex-wrap align-items-center gap-2 small text-muted pt-1">
                            Seleccione un curso para visualizar las materias ya asignadas y las disponibles para adicionar.
                        </div>
                    </div>
                </div>
            </section>

            <!-- PASO 2: SELECCION MULTIPLE DE MATERIAS -->
            <section class="form-section-panel mb-0">
                <div class="form-section-header flex-wrap justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-section-icon icon-purple">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark-emphasis">2. Materias a Adicionar</h5>
                            <small class="text-muted">Marque todas las materias que desea asignar al curso seleccionado.</small>
                        </div>
                    </div>
                    <span class="badge badge-subtle-primary rounded-pill px-3 py-2" id="selectedCountPill">
                        0 seleccionadas
                    </span>
                </div>

                <?php if (empty($activeSubjects)): ?>
                    <div class="alert alert-warning rounded-3 border-0 mb-3">
                        No hay materias activas disponibles. Registre o active materias primero en el módulo de Materias.
                    </div>
                <?php else: ?>
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </span>
                                <input type="text" id="subjectSearchInput" class="form-control" placeholder="Buscar materia por nombre, abreviatura o tipo...">
                                <button type="button" id="btnClearSearch" class="btn btn-outline-secondary btn-clear-search d-none" title="Limpiar búsqueda">
                                    ×
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                            <button type="button" id="btnSelectAllAvailable" class="btn btn-sm btn-outline-primary rounded-3 px-3 py-2 d-inline-flex align-items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                                <span>Seleccionar disponibles</span>
                            </button>
                            <button type="button" id="btnClearSelection" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2" disabled>
                                Limpiar selección
                            </button>
                        </div>
                    </div>

                    <div class="row g-2 pb-3" id="subjectsGrid">
                        <?php foreach ($activeSubjects as $subject): ?>
                            <?php
                            $subjectId = (int) $subject['id_materia'];
                            $isSub = (int) ($subject['es_submateria'] ?? 0) === 1;
                            $isExtra = (int) ($subject['es_extra'] ?? 0) === 1;
                            $typeLabel = $isSub ? 'Submateria' : ($isExtra ? 'Extra' : 'Principal');
                            $searchTokens = trim(implode(' ', array_filter([
                                $subject['nombre'] ?? '',
                                $subject['abreviatura'] ?? '',
                                $subject['materia_padre'] ?? '',
                                $typeLabel,
                            ])));
                            $isInitiallySelected = in_array($subjectId, $selectedSubjectIds, true);
                            ?>
                            <div class="col-md-6 col-xl-4 subject-item"
                                 data-subject-id="<?= $subjectId ?>"
                                 data-search="<?= e(mb_strtolower($searchTokens, 'UTF-8')) ?>">
                                <label class="subject-choice-card h-100 <?= $isInitiallySelected ? 'is-selected' : '' ?>">
                                    <input class="form-check-input subject-checkbox flex-shrink-0 mt-1"
                                           type="checkbox"
                                           name="id_materias[]"
                                           value="<?= $subjectId ?>"
                                           <?= $isInitiallySelected ? 'checked' : '' ?>>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-1">
                                            <span class="fw-semibold text-dark-emphasis"><?= e($subject['nombre']) ?></span>
                                            <?php if (!empty($subject['abreviatura'])): ?>
                                                <span class="badge badge-subtle-secondary font-monospace"><?= e($subject['abreviatura']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            <?php if ($isSub): ?>
                                                <span class="badge badge-subtle-info">Submateria</span>
                                            <?php elseif ($isExtra): ?>
                                                <span class="badge badge-subtle-warning">Extra</span>
                                            <?php else: ?>
                                                <span class="badge badge-subtle-primary">Materia Principal</span>
                                            <?php endif; ?>
                                            <span class="badge subject-assigned-badge d-none"></span>
                                        </div>
                                        <?php if ($isSub && !empty($subject['materia_padre'])): ?>
                                            <small class="text-muted d-block mt-1">De: <?= e($subject['materia_padre']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="noSubjectsMatch" class="text-center py-4 text-muted d-none">
                        No se encontraron materias que coincidan con la búsqueda.
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <div class="form-footer-action d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="<?= e(base_url('/cursos-materias')) ?>" class="btn btn-outline-secondary px-4 py-2 d-inline-flex align-items-center gap-2 rounded-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>Cancelar</span>
            </a>
            <button type="submit"
                    id="btnSubmitAssignments"
                    class="btn btn-primary-gradient px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm"
                    <?= (empty($courses) || empty($activeSubjects)) ? 'disabled' : '' ?>>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                <span id="submitBtnText">Guardar Asignación</span>
                <span class="badge bg-white text-primary rounded-pill d-none" id="submitCountBadge">0</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var assignedByCourse = <?= json_encode((object) $assignedByCourse, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    var form = document.getElementById('courseSubjectsCreateForm');
    var courseSelect = document.getElementById('courseSelect');
    var courseStatusBanner = document.getElementById('courseStatusBanner');
    var searchInput = document.getElementById('subjectSearchInput');
    var btnClearSearch = document.getElementById('btnClearSearch');
    var btnSelectAllAvailable = document.getElementById('btnSelectAllAvailable');
    var btnClearSelection = document.getElementById('btnClearSelection');
    var selectedCountPill = document.getElementById('selectedCountPill');
    var submitBtnText = document.getElementById('submitBtnText');
    var submitCountBadge = document.getElementById('submitCountBadge');
    var btnSubmit = document.getElementById('btnSubmitAssignments');
    var noSubjectsMatch = document.getElementById('noSubjectsMatch');
    var validationAlert = document.getElementById('clientValidationAlert');
    var validationMessage = document.getElementById('clientValidationMessage');
    var subjectItems = Array.prototype.slice.call(document.querySelectorAll('.subject-item'));

    function normalizeText(value) {
        return (value || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    subjectItems.forEach(function(item) {
        item.dataset.searchNormalized = normalizeText(item.dataset.search || '');
    });

    function showValidationWarning(message) {
        if (!validationAlert || !validationMessage) return;
        validationMessage.textContent = message;
        validationAlert.classList.remove('d-none');
        validationAlert.classList.add('d-flex');
        validationAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideValidationWarning() {
        if (!validationAlert) return;
        validationAlert.classList.add('d-none');
        validationAlert.classList.remove('d-flex');
    }

    function updateSelectAvailableButtonState() {
        if (!btnSelectAllAvailable) return;
        var hasVisibleAvailable = subjectItems.some(function(item) {
            if (item.classList.contains('d-none')) return false;
            var cb = item.querySelector('.subject-checkbox');
            return cb && !cb.disabled && !cb.checked;
        });
        btnSelectAllAvailable.disabled = !hasVisibleAvailable;
    }

    function updateSelectionSummary() {
        var selectedCount = 0;
        subjectItems.forEach(function(item) {
            var cb = item.querySelector('.subject-checkbox');
            var card = item.querySelector('.subject-choice-card');
            var isChecked = Boolean(cb && !cb.disabled && cb.checked);
            if (isChecked) {
                selectedCount++;
            }
            if (card) {
                card.classList.toggle('is-selected', isChecked);
            }
        });

        if (selectedCountPill) {
            selectedCountPill.textContent = selectedCount === 1
                ? '1 seleccionada'
                : selectedCount + ' seleccionadas';
        }

        if (submitBtnText) {
            submitBtnText.textContent = selectedCount > 1 ? 'Guardar Asignaciones' : 'Guardar Asignación';
        }

        if (submitCountBadge) {
            if (selectedCount > 0) {
                submitCountBadge.textContent = String(selectedCount);
                submitCountBadge.classList.remove('d-none');
            } else {
                submitCountBadge.classList.add('d-none');
            }
        }

        if (btnClearSelection) {
            btnClearSelection.disabled = selectedCount === 0;
        }

        if (selectedCount > 0 && courseSelect && courseSelect.value) {
            hideValidationWarning();
        }

        updateSelectAvailableButtonState();
    }

    function syncCourseState() {
        var courseId = courseSelect ? courseSelect.value : '';
        var courseAssignments = (courseId && assignedByCourse[courseId]) ? assignedByCourse[courseId] : {};
        var totalCount = subjectItems.length;
        var assignedCount = 0;

        subjectItems.forEach(function(item) {
            var subjectId = item.dataset.subjectId;
            var cb = item.querySelector('.subject-checkbox');
            var card = item.querySelector('.subject-choice-card');
            var badge = item.querySelector('.subject-assigned-badge');
            var hasAssigned = Object.prototype.hasOwnProperty.call(courseAssignments, subjectId);

            if (hasAssigned) {
                assignedCount++;
                if (cb) {
                    cb.checked = false;
                    cb.disabled = true;
                }
                if (card) {
                    card.classList.add('is-assigned');
                    card.classList.remove('is-selected');
                }
                if (badge) {
                    var statusVal = Number(courseAssignments[subjectId]);
                    badge.className = 'badge subject-assigned-badge ' + (statusVal === 1 ? 'badge-subtle-success' : 'badge-subtle-warning');
                    badge.textContent = statusVal === 1 ? 'Ya asignada' : 'Asignada (Inactiva)';
                }
            } else {
                if (cb) {
                    cb.disabled = false;
                }
                if (card) {
                    card.classList.remove('is-assigned');
                }
                if (badge) {
                    badge.className = 'badge subject-assigned-badge d-none';
                    badge.textContent = '';
                }
            }
        });

        var availableCount = totalCount - assignedCount;

        if (courseStatusBanner) {
            if (!courseId) {
                courseStatusBanner.innerHTML = 'Seleccione un curso para visualizar las materias ya asignadas y las disponibles para adicionar.';
            } else if (totalCount === 0) {
                courseStatusBanner.innerHTML = '<span class="badge badge-subtle-warning">No hay materias activas registradas</span>';
            } else if (availableCount === 0) {
                courseStatusBanner.innerHTML = '<span class="badge badge-subtle-warning">Todas las materias activas (' + totalCount + ') ya están asignadas a este curso.</span>';
            } else {
                courseStatusBanner.innerHTML =
                    '<span class="badge badge-subtle-primary">' + availableCount + ' disponibles para asignar</span>' +
                    '<span class="badge badge-subtle-secondary">' + assignedCount + ' ya asignadas en este curso</span>';
            }
        }

        if (btnSubmit) {
            btnSubmit.disabled = !courseSelect || courseSelect.disabled || totalCount === 0 || (Boolean(courseId) && availableCount === 0);
        }

        updateSelectionSummary();
    }

    function applySearchFilter() {
        var query = normalizeText(searchInput ? searchInput.value.trim() : '');
        var visibleCount = 0;

        subjectItems.forEach(function(item) {
            var matches = query === '' || (item.dataset.searchNormalized || '').indexOf(query) !== -1;
            item.classList.toggle('d-none', !matches);
            if (matches) {
                visibleCount++;
            }
        });

        if (noSubjectsMatch && subjectItems.length > 0) {
            noSubjectsMatch.classList.toggle('d-none', visibleCount > 0);
        }

        if (btnClearSearch) {
            btnClearSearch.classList.toggle('d-none', query === '');
        }

        updateSelectAvailableButtonState();
    }

    subjectItems.forEach(function(item) {
        var cb = item.querySelector('.subject-checkbox');
        if (cb) {
            cb.addEventListener('change', updateSelectionSummary);
        }
    });

    if (courseSelect) {
        courseSelect.addEventListener('change', syncCourseState);
    }

    if (searchInput) {
        searchInput.addEventListener('input', applySearchFilter);
    }

    if (btnClearSearch && searchInput) {
        btnClearSearch.addEventListener('click', function() {
            searchInput.value = '';
            applySearchFilter();
            searchInput.focus();
        });
    }

    if (btnSelectAllAvailable) {
        btnSelectAllAvailable.addEventListener('click', function() {
            subjectItems.forEach(function(item) {
                if (item.classList.contains('d-none')) return;
                var cb = item.querySelector('.subject-checkbox');
                if (cb && !cb.disabled) {
                    cb.checked = true;
                }
            });
            updateSelectionSummary();
        });
    }

    if (btnClearSelection) {
        btnClearSelection.addEventListener('click', function() {
            subjectItems.forEach(function(item) {
                var cb = item.querySelector('.subject-checkbox');
                if (cb && !cb.disabled) {
                    cb.checked = false;
                }
            });
            updateSelectionSummary();
        });
    }

    if (form) {
        form.addEventListener('submit', function(event) {
            if (!courseSelect || !courseSelect.value) {
                event.preventDefault();
                showValidationWarning('Seleccione un curso antes de guardar.');
                if (courseSelect) courseSelect.focus();
                return;
            }

            var checkedCount = subjectItems.reduce(function(acc, item) {
                var cb = item.querySelector('.subject-checkbox');
                return acc + (cb && !cb.disabled && cb.checked ? 1 : 0);
            }, 0);

            if (checkedCount === 0) {
                event.preventDefault();
                var allAssigned = subjectItems.every(function(item) {
                    var cb = item.querySelector('.subject-checkbox');
                    return !cb || cb.disabled;
                });
                showValidationWarning(
                    allAssigned
                        ? 'Todas las materias activas ya están asignadas a este curso.'
                        : 'Seleccione al menos una materia para asignar al curso.'
                );
            }
        });
    }

    syncCourseState();
    applySearchFilter();
});
</script>
