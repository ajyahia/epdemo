@if (session($name))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('{{ $name }}'), {
                keyboard: false
            });
            modal.show();
        });
    </script>
@endif

<div class="modal fade" id="{{ $name }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-simple modal-upgrade-plan">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <h3 class="text-{{ $type ?? 'success' }}">{{ $message }}</h3>
                    @if (!empty($details))
                        <p>{{ $details }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
