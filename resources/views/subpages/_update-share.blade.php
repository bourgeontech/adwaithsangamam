<div class="nw-share">
    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" title="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" title="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" title="Share on X"><i class="fab fa-twitter"></i></a>
    <button type="button" title="Copy link"
        onclick="navigator.clipboard.writeText('{{ route('updates.show', $brochure->id) }}').then(() => { this.innerHTML = '<i class=&quot;fas fa-check&quot;></i>'; setTimeout(() => this.innerHTML = '<i class=&quot;fas fa-link&quot;></i>', 1500); })"><i class="fas fa-link"></i></button>
</div>
