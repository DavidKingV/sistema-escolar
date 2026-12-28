<script>const BASE_URL = <?= json_encode($_ENV['BASE_URL'], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/v/bs5/dt-2.0.7/datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?= htmlspecialchars($_ENV['BASE_URL'], ENT_QUOTES, 'UTF-8') ?>/js/global/tema.js?v=<?= filemtime(__DIR__ . '/../../../public/js/global/tema.js') ?>"></script>
<script type="module" src="<?= htmlspecialchars($_ENV['BASE_URL'], ENT_QUOTES, 'UTF-8') ?>/js/utils/sessions.js"></script>
