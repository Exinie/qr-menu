(function () {
    const editUserModal = document.getElementById("editUserModal");
    const deleteButton = document.getElementById("deleteUserButton");

    editUserModal.addEventListener("show.bs.modal", (event) => {
        const button = event.relatedTarget;

        document.getElementById("modalUserId").value = button.getAttribute("data-user-id") || "";
        document.getElementById("modalUsername").value = button.getAttribute("data-username") || "";
        document.getElementById("modalEmail").value = button.getAttribute("data-email") || "";
        document.getElementById("modalIsAdmin").value = button.getAttribute("data-isadmin") ?? "0";
    });

    deleteButton.addEventListener("click", async () => {
        if (!confirm("Bu kullanıcıyı silmek istediğinizden emin misiniz?")) return;

        try {
            await postId("/api/users/delete.php", document.getElementById("modalUserId").value);
            alert("Kullanıcı başarıyla silindi!");
            window.location.reload();
        } catch (error) {
            alert(`Silme işlemi başarısız: ${error.message}`);
        }
    });
})();
