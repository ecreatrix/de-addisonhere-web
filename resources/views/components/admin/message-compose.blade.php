@props([
'id' => false,
'actionable' => [],
])

<form wire:submit.prevent="compose" class="needs-validation @if(session()->has('dashboard-message-compose-messages')) d-none @endif" wire:loading.class="loading">
    @csrf
    <x-form-loading />

    <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="composeRecipient-{{ $id }}" name="composeRecipient" label="Recipients" wire:model.defer="composeRecipient" :options="$actionable">
    </x-larastrap::select>

    <x-larastrap::text error_object="{{ $errors->__toString() }}" id="composeSubject-{{ $id }}" name="composeSubject" container_classes="col-12 required mt-4" label="Subject" wire:model.defer="composeSubject"></x-larastrap::text>

    <x-larastrap::textarea error_object="{{ $errors->__toString() }}" id="composeBody-{{ $id }}" name="composeBody" container_classes="col-12 required mt-4" label="Message" wire:model.defer="composeBody" rows="4"></x-larastrap::textarea>

    <div class="mt-4">
        <button type="submit" class="btn btn-lg btn-outline-secondary">Send Message</button>
    </div>
</form>

<x-form-alert tag="h6" alert="dashboard-alert-compose-messages" />
<x-form-message tag="h6" message="dashboard-message-compose-messages" />