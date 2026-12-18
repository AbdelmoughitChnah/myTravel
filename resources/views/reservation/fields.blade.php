<label for="trip_id">Trip</label>
<select class="form-control" id="trip_id" name="trip_id" required><option value="">Choose a trip</option>@foreach($trips as $trip)<option value="{{ $trip->id }}" @selected((int) old('trip_id', $reservation?->trip_id ?? $selectedTrip?->id) === $trip->id)>{{ $trip->title }} ({{ $trip->duration_nights }} nights)</option>@endforeach</select>
<div class="row">
@foreach(['fname' => 'First name', 'lname' => 'Last name', 'countryOfResidence' => 'Country of residence', 'phoneNumber' => 'Phone number', 'email' => 'Email'] as $field => $label)
<div class="col-md-6"><label for="{{ $field }}">{{ $label }}</label><input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : ($field === 'phoneNumber' ? 'tel' : 'text') }}" value="{{ old($field, $reservation?->$field ?? ($field === 'email' ? auth()->user()->email : '')) }}" maxlength="{{ $field === 'phoneNumber' ? 25 : 255 }}" required></div>
@endforeach
<div class="col-md-6"><label for="dateReservation">Arrival date</label><input class="form-control" id="dateReservation" name="dateReservation" type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('dateReservation', $reservation?->dateReservation) }}" required></div>
@foreach(['numberNight' => ['Nights', 1, 60, $selectedTrip?->duration_nights ?? 5], 'numberOfAdults' => ['Adults', 1, 30, 1], 'numberOfChilds' => ['Children', 0, 30, 0]] as $field => [$label, $min, $max, $default])
<div class="col-md-4"><label for="{{ $field }}">{{ $label }}</label><select class="form-control" id="{{ $field }}" name="{{ $field }}" required>@for($i=$min;$i<=$max;$i++)<option value="{{ $i }}" @selected((int) old($field, $reservation?->$field ?? $default) === $i)>{{ $i }}</option>@endfor</select></div>
@endforeach
</div>
<label for="howdiduknowaboutus">How did you hear about us? (optional)</label><input class="form-control" id="howdiduknowaboutus" name="howdiduknowaboutus" value="{{ old('howdiduknowaboutus', $reservation?->howdiduknowaboutus) }}" maxlength="255">
