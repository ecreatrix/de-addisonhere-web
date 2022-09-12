<form wire:submit.prevent="compose" class="@if(session()->has('assessment-message')) d-none needs-validation @endif" wire:loading.class="loading">
    @csrf
    <x-form-loading />

    <div class="has-validation form-floating required mt-4">
        <select id="compose_recipient" class="form-select form-floating @error('recipient') is-invalid @enderror" name="" wire:model.defer="compose_recipient">
            <option selected="" value="false">Select</option>
            
            @foreach($this->actionable as $key => $name)
                <option value="{{ $key }}">{{ $name }}</option>
            @endforeach
        </select>
        <label for="province" class="">Recipients</label>

        @error('recipient')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div> 

    <x-larastrap::text error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-4" id="compose_subject" label="Subject" wire:model.defer="compose_subject"></x-larastrap::text>

    <x-larastrap::textarea error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-4" id="compose_body" label="Message" wire:model.defer="compose_body" rows="4"></x-larastrap::textarea>

    <div class="mt-4">
        <button type="submit" class="btn btn-lg btn-outline-secondary">Send Message</button>
    </div>
</form>

<x-form-alert tag="h3" alert="dashboard-alert-messages" />
<x-form-message tag="h6" message="dashboard-message-messages" />