<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge Médecin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        * {
            font-size: 20px;
        }

        .badge {
            height: 101mm;
            width: 65mm;
            border: 3px double #919191;
            background: rgba(73, 242, 248, 0.233);
            padding: 5mm;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;

        }

        .doctor-info {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .doctor-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 6mm;
        }

        .hospital-image {
            width: 50px;
            height: 50px;
            margin-bottom: 6mm;
        }

        .hospital-info {
            font-size: 10px;
            line-height: 12px;
        }

        .name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 3mm;
        }

        .speciality {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .hospital-name {
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .hospital-address {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .contact-info {
            font-size: 12px;
        }

        .header__section {
            position: fixed;
        }

        #watermark {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -2000;
            opacity: 0.2;
        }

        .img__content {
            width: 100%;
        }
    </style>
</head>

<body>
    @php
        $watermarkPath = public_path('assets/uploads/agent-badge.jpg');
        $hospitalLogoPath = !empty($agent->hospital?->img_url)
            ? public_path('assets/uploads/hospital/' . $agent->hospital->img_url)
            : null;
        $doctorPhotoPath = !empty($agent->img_url)
            ? public_path('assets/uploads/doctor/' . $agent->img_url)
            : null;
        $defaultAvatarPath = public_path('assets/images/user2.png');
        $resolvedDoctorPhoto = ($doctorPhotoPath && file_exists($doctorPhotoPath))
            ? $doctorPhotoPath
            : (file_exists($defaultAvatarPath) ? $defaultAvatarPath : null);
    @endphp
    <div class="badge">
        @if (file_exists($watermarkPath))
            <div id="watermark">
                <img class="img__content" src="{{ $watermarkPath }}" />
            </div>
        @endif
        @if ($hospitalLogoPath && file_exists($hospitalLogoPath))
            <div class="header__section">
                <img src="{{ $hospitalLogoPath }}" alt="Logo de l'hôpital" class="hospital-image">
            </div>
        @endif
        <br>
        <br>
        <div class="doctor-info">
            @if ($resolvedDoctorPhoto)
                <img src="{{ $resolvedDoctorPhoto }}" alt="Photo du médecin" class="doctor-image">
            @endif
            <div class="doctor-details">
                <div class="name">{{ $agent->user?->name ?? 'Agent de santé' }}</div>
                <div class="speciality">Matricule : {{ $agent->matricule ?? '-' }}</div>
                <div class="speciality">Département : {{ $agent->serviceHospital?->service?->libelle ?? 'Non assigné' }}</div>
                <div class="speciality">
                    @if ($agent->type_agent_id == 1 || $agent->typeAgent?->libelle == 'Médecin')
                        @if ($agent->type_name == 'specialiste')
                            Spécialité : {{ $agent->typeDoctor?->label ?? ($agent->gyneco == 1 ? 'Gynécologue' : 'Spécialiste') }}
                        @else
                            Médecin Généraliste
                        @endif
                    @else
                        Sage femme
                    @endif
                </div>
                <div class="contact-info">Tél. : +{{ $agent->contact ?? '-' }}</div>
            </div>
        </div>
        <br>
        <br>
        <div class="hospital-info">
            <div class="hospital-name">{{ $agent->hospital?->label ?? 'Établissement' }}</div>
            <div class="hospital-address">{{ $agent->hospital?->localiteH?->name ?? $agent->hospital?->localite ?? '' }}</div>
            <div class="contact-info">Tél. : +{{ $agent->hospital?->contact ?? '-' }}</div>
        </div>
    </div>
</body>

</html>
