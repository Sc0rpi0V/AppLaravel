@vite('resources/css/formations-admin.css')
@vite('resources/css/nav-admin.css')

@include('_head-admin')
@include('_nav-admin')

<div class="table-widget">
    <table>
        <caption>
            Formations
            <span class="table-row-count"></span>
        </caption>
        <thead>
            <tr>
                <th>Nom Formation</th>
                <th>Résumé</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Inscrits</th>
            </tr>
        </thead>
        @if(isset($formations) && count($formations) > 0)
            <tbody>
                @foreach($formations as $formation)
                <tr>
                    <td>{{ $formation->title }}</td>
                    <td>{{ $formation->excerpt }}</td>
                    <td>{{ $formation->category }}</td>
                    <td style="white-space: nowrap">{{ $formation->formatted_price }}</td>
                    <td>{{ $formation->users_count }}</td>
                </tr>
                @endforeach
            </tbody>
        @else
            <tr>
                <td colspan="5">Aucune formation trouvée</td>
            </tr>
        @endif
        <tfoot>
            <tr>
                <td colspan="5">
                    <ul class="pagination">
                    </ul>
                </td>
            </tr>
        </tfoot>
    </table>
</div>