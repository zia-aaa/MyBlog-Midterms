
<div class="modal fade"
    id="deleteConfirmationModal"
    tabindex="-1"
    aria-labelledby="deleteConfirmationTitle"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            {{-- modal header --}}
            <div class="modal-header">

                <h5 class="modal-title"
                    id="deleteConfirmationTitle"
                    style="color: #784457;">
                    Confirm Deletion
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>

            {{-- Message --}}
            <div class="modal-body"
                id="deleteConfirmationMessage">
                Are you sure you want to delete this item?
            </div>

            {{-- Modal Buttons --}}
            <div class="modal-footer">

                <button type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteConfirmationForm" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="btn text-white"
                        id="deleteConfirmationButton"
                        style="background-color: #BD6685;">
                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const deleteModal = document.getElementById('deleteConfirmationModal');

        const deleteForm = document.getElementById('deleteConfirmationForm');

        const modalTitle = document.getElementById('deleteConfirmationTitle');

        const modalMessage = document.getElementById('deleteConfirmationMessage');

        const deleteButton = document.getElementById('deleteConfirmationButton');

        document.querySelectorAll('[data-delete-url]').forEach(function (button) {

            button.addEventListener('click', function () {

                deleteForm.action = this.dataset.deleteUrl;

                modalTitle.textContent = this.dataset.deleteTitle || 'Confirm Deletion';

                modalMessage.textContent = this.dataset.deleteMessage || 'Are you sure you want to delete this item?';

                deleteButton.textContent = this.dataset.deleteButton || 'Delete';

            });

        });

    });
</script>
