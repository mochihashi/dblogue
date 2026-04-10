@php if(!@$success) $success = session('success'); @endphp
@if(@$success)
<script>
$(function(){ showSuccess('{{ __("messages.success.$success") }}'); });
</script>
@endif