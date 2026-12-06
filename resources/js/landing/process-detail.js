import gsap from 'gsap';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-dialog-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
});

// A click on the dimmed area (the dialog element itself) closes it, a click inside does not.
document.querySelectorAll('dialog[data-diagram-dialog], dialog[data-material-dialog], dialog[data-video-dialog]').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

const materialDialog = document.querySelector('[data-material-dialog]');

// Only a secure address, or a file of this site, is put in the page, whatever the data holds.
const safeUrl = (url) => {
    if (typeof url !== 'string') {
        return null;
    }

    try {
        const target = new URL(url, window.location.href);

        return target.protocol === 'https:' || target.origin === window.location.origin ? target : null;
    } catch {
        return null;
    }
};

const LINK_CLASS = 'font-semibold text-brand-700 underline underline-offset-4';
const BUTTON_CLASS = 'inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-4 font-bold text-white hover:bg-brand-700';

const anchorTo = (target, text, className) => {
    const anchor = document.createElement('a');
    anchor.href = target.href;
    anchor.textContent = text;
    anchor.className = className;

    return anchor;
};

const safeLink = (url, text) => {
    const target = safeUrl(url);

    if (!target) {
        return null;
    }

    const anchor = anchorTo(target, text, LINK_CLASS);
    anchor.target = '_blank';
    anchor.rel = 'noopener noreferrer';

    return anchor;
};

const fill = (field, nodes) => {
    const target = materialDialog.querySelector(`[data-material-${field}]`);
    target.replaceChildren(...nodes);
    target.classList.toggle('text-ink/60', nodes.length === 0);

    if (nodes.length === 0) {
        target.textContent = '–';
    }
};

const requestLink = () => {
    const anchor = document.createElement('a');
    anchor.href = materialDialog.dataset.contactUrl ?? '#';
    anchor.textContent = materialDialog.dataset.requestLabel ?? '';
    anchor.className = LINK_CLASS;

    return anchor;
};

// An uploaded file is downloaded under a readable name; a link from another website opens in a new tab.
const documentAction = (product, kind) => {
    const doc = product.documents?.[kind];
    const target = safeUrl(doc?.url);

    if (!target) {
        return requestLink();
    }

    if (doc.type === 'file') {
        const anchor = anchorTo(target, materialDialog.dataset.downloadLabel ?? '', BUTTON_CLASS);
        anchor.download = `${product.slug ?? kind}-${kind}.pdf`;

        return anchor;
    }

    const anchor = anchorTo(target, materialDialog.dataset.openLabel ?? '', BUTTON_CLASS);
    anchor.target = '_blank';
    anchor.rel = 'noopener noreferrer';

    return anchor;
};

// The product video plays inside the dialog and is created only when the dialog opens, so it never loads or plays
// behind the page. An embedded player (YouTube or Vimeo) is only built from an https address.
const videoPlayer = (video) => {
    const source = safeUrl(video?.src);

    if (!source) {
        return null;
    }

    if (video.type === 'embed') {
        if (source.protocol !== 'https:') {
            return null;
        }

        const frame = document.createElement('iframe');
        frame.src = source.href;
        frame.title = materialDialog.querySelector('[data-material-name]').textContent ?? '';
        frame.className = 'size-full';
        frame.allow = 'encrypted-media; picture-in-picture; fullscreen';
        frame.allowFullscreen = true;
        frame.referrerPolicy = 'strict-origin-when-cross-origin';

        return frame;
    }

    const player = document.createElement('video');
    player.src = source.href;
    player.controls = true;
    player.playsInline = true;
    player.preload = 'metadata';
    player.className = 'size-full';

    return player;
};

materialDialog?.addEventListener('close', () => {
    materialDialog.querySelector('[data-material-video]').replaceChildren();
});

document.querySelectorAll('[data-material-open]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!materialDialog) {
            return;
        }

        let product = {};

        try {
            product = JSON.parse(button.dataset.product ?? '{}');
        } catch {
            product = {};
        }

        materialDialog.querySelector('[data-material-name]').textContent = product.name ?? '';
        materialDialog.querySelector('[data-material-usage]').textContent = product.usage ?? '';

        const photo = safeUrl(product.image);
        const photoWrap = materialDialog.querySelector('[data-material-image-wrap]');
        const photoImg = materialDialog.querySelector('[data-material-image]');
        photoImg.src = photo ? photo.href : '';
        photoImg.alt = product.name ?? '';
        photoWrap.hidden = photo === null;

        const player = videoPlayer(product.video);
        materialDialog.querySelector('[data-material-video]').replaceChildren(...(player ? [player] : []));
        materialDialog.querySelector('[data-material-video-wrap]').hidden = player === null;

        const hasMedia = photo !== null || player !== null;
        materialDialog.querySelector('[data-material-media]').hidden = !hasMedia;
        materialDialog.querySelector('[data-material-body]').toggleAttribute('data-media', hasMedia);

        materialDialog.querySelectorAll('[data-material-doc]').forEach((item) => {
            item.querySelector('[data-material-doc-action]').replaceChildren(documentAction(product, item.dataset.materialDoc));
        });

        fill('ecommerce', (product.links ?? []).map((link) => safeLink(link.url, link.label)).filter(Boolean).flatMap((anchor, index) => (index === 0 ? [anchor] : [document.createTextNode(' · '), anchor])));

        materialDialog.querySelector('[data-material-block="ecommerce"]').hidden = (product.links ?? []).length === 0;

        fill('price', product.price ? [document.createTextNode(product.price)] : [requestLink()]);

        materialDialog.showModal();
    });
});

const diagramDialog = document.querySelector('[data-diagram-dialog]');

if (diagramDialog) {
    const nodes = [...diagramDialog.querySelectorAll('[data-diagram-node]')];
    let timeline = null;

    const reset = () => {
        timeline?.kill();
        diagramDialog.querySelectorAll('[data-diagram-badge]').forEach((badge) => badge.removeAttribute('data-reached'));
        gsap.set(nodes, { clearProps: 'opacity,y' });
        gsap.set(diagramDialog.querySelectorAll('[data-diagram-link]'), { clearProps: 'transform' });
    };

    // Each step appears, its badge turns crimson (data-reached), and the line to the next step draws itself.
    const play = () => {
        reset();

        if (reduced) {
            return;
        }

        timeline = gsap.timeline();

        nodes.forEach((node) => {
            const badge = node.querySelector('[data-diagram-badge]');
            const link = node.querySelector('[data-diagram-link]');

            timeline
                .fromTo(node, { opacity: 0.25, y: 12 }, { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' })
                .call(() => badge.setAttribute('data-reached', ''), null, '<0.1');

            if (link) {
                timeline.fromTo(link, { scaleX: 0 }, { scaleX: 1, duration: 0.4, ease: 'power1.inOut' }, '>-0.05');
            }
        });
    };

    document.querySelectorAll('[data-diagram-open]').forEach((button) => {
        button.addEventListener('click', () => {
            diagramDialog.showModal();
            play();
        });
    });

    diagramDialog.querySelector('[data-diagram-replay]')?.addEventListener('click', play);
    diagramDialog.addEventListener('close', reset);
}

const videoDialog = document.querySelector('[data-video-dialog]');

// The player loads only when the dialog opens, and waits for the visitor to press play. Closing pauses a video
// file and unloads an embedded player, so nothing keeps playing behind the page.
if (videoDialog) {
    const media = videoDialog.querySelector('[data-video-media]');

    document.querySelectorAll('[data-video-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (media && !media.getAttribute('src')) {
                media.setAttribute('src', media.dataset.src ?? '');
            }

            videoDialog.showModal();
        });
    });

    videoDialog.addEventListener('close', () => {
        if (media instanceof HTMLVideoElement) {
            media.pause();
        } else {
            media?.removeAttribute('src');
        }
    });
}
