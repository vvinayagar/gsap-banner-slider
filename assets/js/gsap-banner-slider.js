(() => {
  const sliders = document.querySelectorAll('.gbs-slider');
  if (!sliders.length) {
    return;
  }

  const markElementorParents = (slider) => {
    let parent = slider.parentElement;
    while (parent) {
      if (parent.classList) {
        if (parent.classList.contains('e-flex')) {
          parent.classList.add('gbs-slider-host-flex');
        }
        if (parent.classList.contains('e-con')) {
          parent.classList.add('gbs-slider-host');
        }
        if (parent.classList.contains('e-con-inner')) {
          parent.classList.add('gbs-slider-host-inner');
        }
        if (parent.classList.contains('elementor-widget-container')) {
          parent.classList.add('gbs-slider-widget-container');
        }
      }
      parent = parent.parentElement;
    }
  };

  const ensureVisible = (element) => {
    if (!element) {
      return;
    }
    element.style.opacity = '1';
    element.style.visibility = 'visible';
    element.style.transform = 'none';
  };

  const cleanupVisibility = () => {
    sliders.forEach((slider) => {
      ensureVisible(slider);
      let parent = slider.parentElement;
      while (parent) {
        if (parent.classList && parent.classList.contains('elementor-invisible')) {
          parent.classList.remove('elementor-invisible');
        }
        ensureVisible(parent);
        parent = parent.parentElement;
      }
    });
  };

  sliders.forEach((slider) => {
    markElementorParents(slider);
  });

  cleanupVisibility();
  let visibilityAttempts = 0;
  const visibilityInterval = setInterval(() => {
    cleanupVisibility();
    visibilityAttempts += 1;
    if (visibilityAttempts >= 40) {
      clearInterval(visibilityInterval);
    }
  }, 100);

  if (!window.gsap) {
    sliders.forEach((slider) => {
      const firstSlide = slider.querySelector('.gbs-slide');
      if (!firstSlide) {
        return;
      }
      firstSlide.classList.add('is-active');
      firstSlide.style.opacity = 1;
      const content = firstSlide.querySelector('.gbs-content');
      if (content) {
        content.classList.add('is-visible');
      }
    });
    return;
  }

  const setVideoState = (slide, active) => {
    const video = slide.querySelector('video');
    if (!video) {
      return;
    }
    if (active) {
      video.play().catch(() => {});
    } else {
      video.pause();
      try {
        video.currentTime = 0;
      } catch (err) {
        // Ignore seek errors for streaming.
      }
    }
  };

  const createOverlayAnimator = (overlay, revealDuration, coverDuration) => {
    const paths = overlay.querySelectorAll('.shape-overlays__path');
    const numPoints = 10;
    const numPaths = paths.length;
    const delayPointsMax = 0.3;
    const delayPerPath = 0.2;
    const duration = 0.9;
    let pointsDelay = [];
    let allPoints = [];

    for (let i = 0; i < numPaths; i += 1) {
      let points = [];
      allPoints.push(points);
      for (let j = 0; j < numPoints; j += 1) {
        points.push(100);
      }
    }

    const render = () => {
      for (let i = 0; i < numPaths; i += 1) {
        let path = paths[i];
        let points = allPoints[i];

        let d = '';
        d += `M 0 ${points[0]} C`;

        for (let j = 0; j < numPoints - 1; j += 1) {
          let p = (j + 1) / (numPoints - 1) * 100;
          let cp = p - (1 / (numPoints - 1) * 100) / 2;
          d += ` ${cp} ${points[j]} ${cp} ${points[j + 1]} ${p} ${points[j + 1]}`;
        }

        d += ' V 0 H 0';
        path.setAttribute('d', d);
      }
    };

    const buildTimeline = (targetY) => {
      const animDuration = targetY === 0 ? revealDuration : coverDuration;
      const reverse = targetY === 0;
      const tl = gsap.timeline({
        defaults: { ease: 'power2.inOut', duration: animDuration },
        onUpdate: render
      });

      for (let i = 0; i < numPoints; i += 1) {
        pointsDelay[i] = Math.random() * delayPointsMax;
      }

      for (let i = 0; i < numPaths; i += 1) {
        let points = allPoints[i];
        let pathDelay = delayPerPath * (reverse ? (numPaths - i - 1) : i);

        for (let j = 0; j < numPoints; j += 1) {
          let delay = pointsDelay[j];
          tl.to(points, { [j]: targetY }, delay + pathDelay);
        }
      }

      return tl;
    };

    const setOpenState = (value) => {
      for (let i = 0; i < numPaths; i += 1) {
        for (let j = 0; j < numPoints; j += 1) {
          allPoints[i][j] = value;
        }
      }
      render();
    };

    return {
      reveal: () => buildTimeline(0),
      cover: () => buildTimeline(100),
      renderInitial: () => setOpenState(0),
      hide: () => setOpenState(0)
    };
  };

  const createCheckerAnimator = (checker, revealDuration, coverDuration, rows = 6, cols = 6) => {
    const cells = Array.from(checker.querySelectorAll('.gbs-checker-cell'));
    if (!cells.length) {
      return null;
    }

    const applyImage = (url) => {
      if (!url) {
        return false;
      }
      cells.forEach((cell, index) => {
        const row = Math.floor(index / cols);
        const col = index % cols;
        const x = cols > 1 ? (col / (cols - 1)) * 100 : 0;
        const y = rows > 1 ? (row / (rows - 1)) * 100 : 0;
        cell.style.backgroundImage = `url("${url}")`;
        cell.style.backgroundSize = `${cols * 100}% ${rows * 100}%`;
        cell.style.backgroundPosition = `${x}% ${y}%`;
        cell.style.backgroundRepeat = 'no-repeat';
      });
      return true;
    };

    const setState = (scale) => {
      gsap.set(cells, { scale, opacity: scale > 0 ? 1 : 0, transformOrigin: 'center' });
    };

    const buildTimeline = (targetScale, duration) => {
      return gsap.timeline({
        defaults: { ease: 'power2.inOut', duration }
      }).to(cells, {
        scale: targetScale,
        opacity: targetScale > 0 ? 1 : 0,
        stagger: {
          each: 0.02,
          from: 'random'
        }
      }, 0);
    };

    return {
      prepare: (url) => applyImage(url),
      reveal: () => buildTimeline(0, revealDuration),
      cover: () => buildTimeline(1, coverDuration),
      renderInitial: () => setState(0),
      hide: () => setState(0)
    };
  };

  const getSlideAxis = (direction) => {
    if (direction === 'up' || direction === 'down') {
      return 'yPercent';
    }
    return 'xPercent';
  };

  const getSlideOffset = (direction) => {
    if (direction === 'right' || direction === 'down') {
      return 100;
    }
    return -100;
  };

  const inView = (element) => {
    if (!element) {
      return false;
    }
    const rect = element.getBoundingClientRect();
    return rect.top < window.innerHeight && rect.bottom > 0;
  };

  const resetTextAnimation = (slide) => {
    const content = slide.querySelector('.gbs-content');
    if (!content) {
      return;
    }
    content.classList.remove('is-visible');
    content.classList.remove('animate__animated');
    const animClass = content.dataset.textAnim;
    if (animClass) {
      content.classList.remove(animClass);
    }
  };

  const playTextAnimation = (slide) => {
    const content = slide.querySelector('.gbs-content');
    if (!content) {
      return;
    }
    const animClass = content.dataset.textAnim;
    if (!animClass) {
      return;
    }
    content.classList.add('is-visible');
    content.classList.add('animate__animated', animClass);
  };

  sliders.forEach((slider) => {
    const slides = Array.from(slider.querySelectorAll('.gbs-slide'));
    if (!slides.length) {
      return;
    }

    const config = slider.dataset.config ? JSON.parse(slider.dataset.config) : {};
    const autoplay = !!config.autoplay;
    const duration = Number(config.duration || 5);
    const transition = Number(config.transition || 0.8);
    const transitionStyle = config.transition_style || 'overlay';
    const overlayAnimation = config.overlay_animation || 'morph';
    const slideDirection = config.slide_direction || 'left';
    const loop = !!config.loop;
    const showArrows = config.show_arrows !== false;
    const showDots = config.show_dots !== false;

    const prevButton = slider.querySelector('.gbs-prev');
    const nextButton = slider.querySelector('.gbs-next');
    const dotsContainer = slider.querySelector('.gbs-dots');
    const overlay = slider.querySelector('.gbs-shape-overlays');
    const checker = slider.querySelector('.gbs-checker');
    const overlayReveal = Number(config.overlay_reveal || 0.9);
    const overlayCover = Number(config.overlay_cover || 0.2);
    const overlayAnim = overlay ? createOverlayAnimator(overlay, overlayReveal, overlayCover) : null;
    const checkerAnim = checker ? createCheckerAnimator(checker, overlayReveal, overlayCover) : null;
    let overlayToggle = false;

    const setActiveOverlay = (type) => {
      if (type === 'checker' && checkerAnim) {
        checkerAnim.renderInitial();
        overlayAnim?.hide();
        return checkerAnim;
      }
      if (overlayAnim) {
        overlayAnim.renderInitial();
        checkerAnim?.hide();
        return overlayAnim;
      }
      return checkerAnim;
    };

    const pickOverlay = () => {
      if (overlayAnimation === 'mix') {
        overlayToggle = !overlayToggle;
        return overlayToggle ? 'morph' : 'checker';
      }
      return overlayAnimation;
    };

    const getSlideImage = (slide) => {
      if (!slide) {
        return null;
      }
      const img = slide.querySelector('.gbs-media img');
      if (img && img.src) {
        return img.src;
      }
      return null;
    };

    if (!showArrows) {
      prevButton?.classList.add('gbs-hidden');
      nextButton?.classList.add('gbs-hidden');
    }
    if (!showDots) {
      dotsContainer?.classList.add('gbs-hidden');
    }

    let current = 0;
    let timer = null;
    let animating = false;

    const updateDots = () => {
      if (!dotsContainer) {
        return;
      }
      dotsContainer.innerHTML = '';
      slides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = index === current ? 'gbs-dot is-active' : 'gbs-dot';
        dot.addEventListener('click', () => {
          if (index !== current) {
            goTo(index);
          }
        });
        dotsContainer.appendChild(dot);
      });
    };

    const applyMediaMotion = (slide) => {
      const media = slide.querySelector('.gbs-media img, .gbs-media video');
      if (!media) {
        return;
      }
      const zoom = slide.dataset.zoom === '1';
      const zoomScale = Number(slide.dataset.zoomScale || 1.08);
      const parallax = slide.dataset.parallax === '1';
      const parallaxAmount = Number(slide.dataset.parallaxAmount || 30);

      gsap.killTweensOf(media);
      gsap.set(media, { scale: 1, y: 0 });

      if (parallax) {
        gsap.fromTo(media, { y: parallaxAmount }, { y: 0, duration: transition, ease: 'power2.out' });
      }
      if (zoom) {
        gsap.to(media, { scale: zoomScale, duration: duration, ease: 'none' });
      }
    };

    const showSlide = (index, immediate = false) => {
      slides.forEach((slide, idx) => {
        if (idx === index) {
          slide.classList.add('is-active');
        } else {
          slide.classList.remove('is-active');
          slide.style.opacity = 0;
        }
        gsap.set(slide, { xPercent: 0, yPercent: 0 });
      });

      setVideoState(slides[index], true);
      slides.forEach((slide, idx) => {
        if (idx !== index) {
          setVideoState(slide, false);
        }
      });

      resetTextAnimation(slides[index]);

      if (immediate) {
        gsap.set(slides[index], { autoAlpha: 1 });
        applyMediaMotion(slides[index]);
        return;
      }
      gsap.fromTo(slides[index], { autoAlpha: 0 }, { autoAlpha: 1, duration: transition * 0.6 });
      applyMediaMotion(slides[index]);
    };

    const slideTransition = (currentSlide, nextSlide) => {
      const axis = getSlideAxis(slideDirection);
      const offset = getSlideOffset(slideDirection);
      const exit = -offset;

      gsap.set(nextSlide, { autoAlpha: 1, [axis]: offset });
      const tl = gsap.timeline();
      tl.to(currentSlide, { [axis]: exit, autoAlpha: 0, duration: transition, ease: 'power2.inOut' }, 0);
      tl.to(nextSlide, { [axis]: 0, autoAlpha: 1, duration: transition, ease: 'power2.inOut' }, 0);
      return tl;
    };

    const goTo = (index) => {
      if (animating || index === current) {
        return;
      }
      if (!loop && (index < 0 || index >= slides.length)) {
        return;
      }
      const nextIndex = (index + slides.length) % slides.length;
      animating = true;

      const currentSlide = slides[current];
      const nextSlide = slides[nextIndex];

      if (transitionStyle === 'slide') {
        slideTransition(currentSlide, nextSlide).eventCallback('onComplete', () => {
          current = nextIndex;
          showSlide(current, true);
          if (inView(slider)) {
            setTimeout(() => playTextAnimation(slides[current]), Math.max(0, transition * 1000));
          }
          animating = false;
        });
      } else {
        let overlayType = pickOverlay();
        if (overlayType === 'checker') {
          const nextImage = getSlideImage(nextSlide);
          if (!checkerAnim || !checkerAnim.prepare(nextImage)) {
            overlayType = 'morph';
          }
        }
        const animator = setActiveOverlay(overlayType);
        const coverTl = animator ? animator.cover() : gsap.timeline();
        coverTl.eventCallback('onComplete', () => {
          gsap.to(currentSlide, { autoAlpha: 0, duration: transition * 0.3 });
          current = nextIndex;
          showSlide(current, true);

          const revealTl = animator ? animator.reveal() : gsap.timeline();
          revealTl.eventCallback('onComplete', () => {
            if (inView(slider)) {
              setTimeout(() => playTextAnimation(slides[current]), 100);
            }
            animating = false;
          });
        });
      }

      schedule();
      updateDots();
    };

    const schedule = () => {
      if (!autoplay) {
        return;
      }
      if (timer) {
        clearInterval(timer);
      }
      timer = setInterval(() => {
        goTo(current + 1);
      }, Math.max(1, duration) * 1000);
    };

    prevButton?.addEventListener('click', () => goTo(current - 1));
    nextButton?.addEventListener('click', () => goTo(current + 1));

    showSlide(current, true);
    if (transitionStyle === 'overlay') {
      let overlayType = pickOverlay();
      if (overlayType === 'checker') {
        const nextImage = getSlideImage(slides[current]);
        if (!checkerAnim || !checkerAnim.prepare(nextImage)) {
          overlayType = 'morph';
        }
      }
      const animator = setActiveOverlay(overlayType);
      animator?.reveal();
    }
    if (inView(slider)) {
      setTimeout(() => playTextAnimation(slides[current]), Math.max(0, transition * 1000));
    } else {
      const onScroll = () => {
        if (inView(slider)) {
          playTextAnimation(slides[current]);
          window.removeEventListener('scroll', onScroll, { passive: true });
        }
      };
      window.addEventListener('scroll', onScroll, { passive: true });
    }
    updateDots();
    schedule();
  });
})();
