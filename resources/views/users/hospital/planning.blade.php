@php
    $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
    $isUpdate = $status == 'update';
    $checkedDays = $isUpdate ? (json_decode($planning->days ?? '[]', true) ?? []) : [];
    $startTimes = $isUpdate ? (json_decode($planning->hour_start ?? '[]', true) ?? []) : [];
    $endTimes = $isUpdate ? (json_decode($planning->hour_end ?? '[]', true) ?? []) : [];
@endphp

<div class="box-header">
    <h4 class="box-title text-info mb-0 mt-12"><i class="ti-agenda me-15"></i> Jours de disponibilité</h4>
</div>

<div class="box-body">
    <div class="row">
        @foreach ($days as $key => $day)
            @php
                $isChecked = in_array($key, $checkedDays);
                $start = $isChecked ? ($startTimes[$key] ?? '') : '';
                $end = $isChecked ? ($endTimes[$key] ?? '') : '';
            @endphp
            <div class="col-lg-4 p-2 border planning-day">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <input type="checkbox" id="day{{ $key + 1 }}" name="day[]" value="{{ $key }}"
                            class="chk-col-info" {{ $isChecked ? 'checked' : '' }} />
                        <label for="day{{ $key + 1 }}">{{ $day }}</label>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="planning-time">
                            <label for="time{{ $key + 1 }}" class="planning-time-label">Début</label>
                            <input type="time" value="{{ $start }}" class="input" name="time[]" id="time{{ $key + 1 }}">
                        </div>
                        <span class="text-muted">–</span>
                        <div class="planning-time">
                            <label for="time_end{{ $key + 1 }}" class="planning-time-label">Fin <small>(facultatif)</small></label>
                            <input type="time" value="{{ $end }}" class="input planning-end" name="time_end[]"
                                id="time_end{{ $key + 1 }}" {{ $start ? '' : 'readonly' }}
                                title="{{ $start ? '' : 'Choisissez d\'abord l\'heure de début' }}">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @unless ($isUpdate)
        @error('day')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        @error('time')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    @endunless
</div>

<style>
    .input {
        outline: none;
        border: none;
    }

    .input:focus {
        outline: none;
    }

    .planning-time {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }

    .planning-time-label {
        font-size: 11px;
        color: #6c757d;
        margin-bottom: 2px;
    }

    .planning-time-label small {
        font-size: 10px;
    }

    /* Heure de fin grisée tant que l'heure de début n'est pas choisie */
    .planning-end[readonly] {
        opacity: .45;
        cursor: not-allowed;
    }
</style>

<script>
    $(document).ready(function() {
        // Jour coché => heure de début obligatoire (heure de fin toujours facultative)
        $("[id^='day']").change(function() {
            var dayId = $(this).attr('id').replace('day', '');
            $("#time" + dayId).prop('required', $(this).prop('checked'));
        });

        // L'heure de fin devient saisissable dès qu'une heure de début est choisie
        $("input[name='time[]']").on('change input', function() {
            var dayId = $(this).attr('id').replace('time', '');
            var endInput = $("#time_end" + dayId);
            if ($(this).val()) {
                endInput.prop('readonly', false).attr('title', '');
            } else {
                endInput.val('').prop('readonly', true).attr('title', "Choisissez d'abord l'heure de début");
            }
        });
    });
</script>
