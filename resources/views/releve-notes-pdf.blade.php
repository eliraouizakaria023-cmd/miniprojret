<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relevé de Notes - {{ $etudiant->nom }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .info-section {
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
        }
        .info-value {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #007bff;
        }
        .summary-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .summary-label {
            font-weight: bold;
            width: 150px;
        }
        .summary-value {
            flex: 1;
        }
        .mention {
            font-weight: bold;
            color: #007bff;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relevé de Notes</h1>
        <p>{{ date('d/m/Y') }}</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Nom de l'étudiant :</div>
            <div class="info-value">{{ $etudiant->nom }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Âge :</div>
            <div class="info-value">{{ $etudiant->age }} ans</div>
        </div>
        <div class="info-row">
            <div class="info-label">Email :</div>
            <div class="info-value">{{ $etudiant->email }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Classe :</div>
            <div class="info-value">{{ $etudiant->classe ? $etudiant->classe->nom : 'Non assignée' }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            @if($etudiant->matieres->isEmpty())
                <tr>
                    <td colspan="2" style="text-align: center;">Aucune matière assignée</td>
                </tr>
            @else
                @foreach($etudiant->matieres as $matiere)
                    <tr>
                        <td>{{ $matiere->nom }}</td>
                        <td>{{ $matiere->pivot->note }}/20</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-label">Moyenne générale :</div>
            <div class="summary-value">{{ number_format($moyenne, 2, ',', ' ') }}/20</div>
        </div>
        <div class="summary-row">
            <div class="summary-label">Mention :</div>
            <div class="summary-value mention">{{ $mention }}</div>
        </div>
    </div>

    <div class="footer">
        <p>Document généré le {{ date('d/m/Y à H:i') }}</p>
    </div>
</body>
</html>
