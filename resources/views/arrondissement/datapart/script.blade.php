<script>
$(document).ready(function() {
    function fetchReports() {
        let query = $('#searchReports').val();
        let date = $('#filterDate').val(); // récupère la date
        let arrondissementId = "{{ $arrondissement->id }}";

        $.ajax({
            url: '/arrondissement/' + arrondissementId + '/rapports/search',
            type: 'GET',
            data: { query: query, date: date },
            success: function(response) {
                $('#rapportsTable').html(response.html);
            }
        });
    }

    // Recherche en temps réel
    $('#searchReports').on('keyup', fetchReports);
    // Filtre par date
    $('#filterDate').on('change', fetchReports);

    $('#export_fermes form').on('submit', function() {
    $('#exportSearch').val($('#searchReports').val());
    $('#exportDate').val($('#filterDate').val());
});

});

</script>