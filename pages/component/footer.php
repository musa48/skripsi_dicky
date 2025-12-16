<section>
  <footer class="justify-content-end px-3 py-2 text-white d-flex flex-row" style="background-color: #0a4275;">
    © 2025 Copyright
    <p class="px-4 fw-bolder">Nasi Caping Gunung Siaga</p>
  </footer>
</section>
</body>
</html>
<script>
    $('#btnDropdown').on('click', function () {
    const icon = $('#dropdownIcon');

    if (icon.hasClass('bi-caret-down-fill')) {
        icon.removeClass('bi-caret-down-fill').addClass('bi-caret-up-fill');
    } else {
        icon.removeClass('bi-caret-up-fill').addClass('bi-caret-down-fill');
    }
    });
    $(document).on('hide.bs.dropdown', function () {
        $('#dropdownIcon').removeClass('bi-caret-up-fill').addClass('bi-caret-down-fill');
    });

    $('#actLogout').on('click', function(e) {
        e.preventDefault();
        $.ajax({
            url: '../../backend/api_login.php?action=logout',
            type: 'POST',
            dataType: 'json',
            success: function(res) {
            if (res.status === "success") {
                alert(res.message);
                setTimeout(() => window.location.href = '/pages/login.php', 1000);
            } else {
                alert("Gagal Logout");
            }
            },
            error: function() {
                alert("Terjadi masalah saat proses logout")
            }
        });
    });
</script>