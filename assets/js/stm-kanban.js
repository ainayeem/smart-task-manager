/**
 * Smart Task Manager - kanban board drag & drop.
 *
 * Cards can be dragged between columns AND reordered within a column (priority).
 * On drop, the target column's full top-to-bottom order is sent to admin-ajax
 * and persisted. Reads endpoint + nonce from the localized STM_Data global.
 */
( function () {
	'use strict';

	var board = document.getElementById( 'stm-board-root' );

	if ( ! board || typeof window.STM_Data === 'undefined' ) {
		return;
	}

	var dragged    = null; // card being dragged
	var origParent = null; // its list at drag start (for revert)
	var origNext   = null; // its next sibling at drag start (for revert)

	/* ---- Sonner-style toasts ------------------------------------------- */

	function toaster() {
		var host = document.getElementById( 'stm-toaster' );

		if ( ! host ) {
			host = document.createElement( 'div' );
			host.id = 'stm-toaster';
			host.className = 'stm-toaster';
			document.body.appendChild( host );
		}

		return host;
	}

	/**
	 * Shows a toast that slides in, then auto-dismisses. Click closes early.
	 *
	 * @param {string} message Text to display.
	 * @param {string} type    'success' or 'error'.
	 */
	function toast( message, type ) {
		var host  = toaster();
		var el    = document.createElement( 'div' );
		var icon  = document.createElement( 'span' );
		var label = document.createElement( 'span' );
		var timer;

		el.className = 'stm-toast stm-toast--' + ( 'error' === type ? 'error' : 'success' );
		el.setAttribute( 'role', 'status' );

		icon.className = 'stm-toast__icon';
		icon.setAttribute( 'aria-hidden', 'true' );
		icon.textContent = 'error' === type ? '!' : '✓';

		label.className = 'stm-toast__msg';
		label.textContent = message;

		el.appendChild( icon );
		el.appendChild( label );
		host.appendChild( el );

		requestAnimationFrame( function () {
			requestAnimationFrame( function () {
				el.classList.add( 'stm-toast--visible' );
			} );
		} );

		function dismiss() {
			clearTimeout( timer );
			el.classList.remove( 'stm-toast--visible' );
			el.classList.add( 'stm-toast--hide' );
			setTimeout( function () {
				if ( el.parentNode ) {
					el.parentNode.removeChild( el );
				}
			}, 240 );
		}

		timer = setTimeout( dismiss, 4000 );
		el.addEventListener( 'click', dismiss );
	}

	/* ---- Board helpers ------------------------------------------------- */

	/**
	 * Recomputes the count badge and empty-state placeholder for every column.
	 */
	function refreshCounts() {
		board.querySelectorAll( '.stm-column' ).forEach( function ( column ) {
			var list  = column.querySelector( '.stm-column__list' );
			var count = column.querySelectorAll( '.stm-card' ).length;
			var badge = column.querySelector( '.stm-column__count' );
			var empty = list.querySelector( '.stm-column__empty' );

			if ( badge ) {
				badge.textContent = String( count );
			}

			if ( 0 === count && ! empty ) {
				var placeholder = document.createElement( 'p' );
				placeholder.className = 'stm-column__empty';
				placeholder.textContent = window.STM_Data.emptyLabel;
				list.appendChild( placeholder );
			} else if ( count > 0 && empty ) {
				empty.parentNode.removeChild( empty );
			}
		} );
	}

	/**
	 * Finds the card the dragged element should be inserted before for a given
	 * pointer Y position, or null to append at the end.
	 *
	 * @param {HTMLElement} list Column list element.
	 * @param {number}      y    Pointer clientY.
	 * @return {HTMLElement|null} Card to insert before, or null.
	 */
	function cardAfter( list, y ) {
		var cards = Array.prototype.slice.call(
			list.querySelectorAll( '.stm-card:not(.stm-card--dragging)' )
		);
		var closest = { offset: -Infinity, element: null };

		cards.forEach( function ( card ) {
			var box    = card.getBoundingClientRect();
			var offset = y - box.top - box.height / 2;

			if ( offset < 0 && offset > closest.offset ) {
				closest = { offset: offset, element: card };
			}
		} );

		return closest.element;
	}

	/**
	 * Persists the target column's order + status. Reverts the DOM on failure.
	 *
	 * @param {HTMLElement} column Target column.
	 * @param {string}      status Target status value.
	 */
	function persist( column, status ) {
		var card  = dragged;
		var from  = origParent;
		var after = origNext;
		var ids   = Array.prototype.slice.call( column.querySelectorAll( '.stm-card' ) ).map( function ( c ) {
			return c.getAttribute( 'data-task-id' );
		} );
		var body = new URLSearchParams();

		body.append( 'action', window.STM_Data.action );
		body.append( 'nonce', window.STM_Data.nonce );
		body.append( 'status', status );
		ids.forEach( function ( id ) {
			body.append( 'ids[]', id );
		} );

		function revert() {
			if ( after && after.parentNode === from ) {
				from.insertBefore( card, after );
			} else {
				from.appendChild( card );
			}
			card.setAttribute( 'data-status', from.closest( '.stm-column' ).getAttribute( 'data-status' ) );
			refreshCounts();
			toast( window.STM_Data.moveError, 'error' );
		}

		fetch( window.STM_Data.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString()
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( ! result || ! result.success ) {
					revert();
				}
			} )
			.catch( revert );
	}

	/* ---- Drag events --------------------------------------------------- */

	board.addEventListener( 'dragstart', function ( event ) {
		var card = event.target.closest( '.stm-card' );

		if ( ! card ) {
			return;
		}

		dragged    = card;
		origParent = card.parentNode;
		origNext   = card.nextSibling;

		card.classList.add( 'stm-card--dragging' );
		event.dataTransfer.effectAllowed = 'move';
	} );

	board.addEventListener( 'dragend', function () {
		if ( dragged ) {
			dragged.classList.remove( 'stm-card--dragging' );
			dragged = null;
		}

		board.querySelectorAll( '.stm-column--drop-target' ).forEach( function ( column ) {
			column.classList.remove( 'stm-column--drop-target' );
		} );
	} );

	board.addEventListener( 'dragover', function ( event ) {
		var column = event.target.closest( '.stm-column' );

		if ( ! column || ! dragged ) {
			return;
		}

		event.preventDefault();
		event.dataTransfer.dropEffect = 'move';

		board.querySelectorAll( '.stm-column--drop-target' ).forEach( function ( c ) {
			if ( c !== column ) {
				c.classList.remove( 'stm-column--drop-target' );
			}
		} );
		column.classList.add( 'stm-column--drop-target' );
	} );

	board.addEventListener( 'drop', function ( event ) {
		var column = event.target.closest( '.stm-column' );

		if ( ! column || ! dragged ) {
			return;
		}

		event.preventDefault();
		column.classList.remove( 'stm-column--drop-target' );

		var list  = column.querySelector( '.stm-column__list' );
		var empty = list.querySelector( '.stm-column__empty' );
		var after = cardAfter( list, event.clientY );

		if ( empty ) {
			empty.parentNode.removeChild( empty );
		}

		// Insert at the pointer position (enables in-column reordering).
		if ( after ) {
			list.insertBefore( dragged, after );
		} else {
			list.appendChild( dragged );
		}

		var newStatus = column.getAttribute( 'data-status' );

		dragged.setAttribute( 'data-status', newStatus );
		refreshCounts();
		persist( column, newStatus );
	} );

	/* ---- Delete ------------------------------------------------------- */

	/**
	 * Deletes a task via AJAX and removes its card on success.
	 *
	 * @param {HTMLElement} card Card element to delete.
	 */
	function deleteCard( card ) {
		var id   = card.getAttribute( 'data-task-id' );
		var body = new URLSearchParams();

		body.append( 'action', window.STM_Data.deleteAction );
		body.append( 'nonce', window.STM_Data.nonce );
		body.append( 'task_id', id );

		card.style.pointerEvents = 'none';
		card.style.opacity = '0.5';

		fetch( window.STM_Data.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString()
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( result && result.success ) {
					card.parentNode.removeChild( card );
					refreshCounts();
					toast( window.STM_Data.deleted, 'success' );
				} else {
					card.style.pointerEvents = '';
					card.style.opacity = '';
					toast( window.STM_Data.deleteError, 'error' );
				}
			} )
			.catch( function () {
				card.style.pointerEvents = '';
				card.style.opacity = '';
				toast( window.STM_Data.deleteError, 'error' );
			} );
	}

	board.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest( '.stm-card__delete' );

		if ( ! btn ) {
			return;
		}

		event.preventDefault();

		var card = btn.closest( '.stm-card' );

		if ( card && window.confirm( window.STM_Data.deleteConfirm ) ) {
			deleteCard( card );
		}
	} );

	/* ---- New Task modal ----------------------------------------------- */

	/**
	 * Builds a card element matching the server-rendered markup.
	 *
	 * @param {Object} task Task with id, title, status, description.
	 * @return {HTMLElement} Card element.
	 */
	function buildCard( task ) {
		var card = document.createElement( 'div' );
		card.className = 'stm-card';
		card.setAttribute( 'draggable', 'true' );
		card.setAttribute( 'data-task-id', task.id );
		card.setAttribute( 'data-status', task.status );

		var body = document.createElement( 'div' );
		body.className = 'stm-card__body';

		var title = document.createElement( 'span' );
		title.className = 'stm-card__title';
		title.textContent = task.title;
		body.appendChild( title );

		if ( task.description && '' !== task.description.trim() ) {
			var desc = document.createElement( 'p' );
			desc.className = 'stm-card__desc';
			desc.textContent = task.description;
			body.appendChild( desc );
		}

		var actions = document.createElement( 'div' );
		actions.className = 'stm-card__actions';

		var edit = document.createElement( 'button' );
		edit.type = 'button';
		edit.className = 'stm-card__edit';
		edit.setAttribute( 'draggable', 'false' );
		edit.setAttribute( 'data-task-id', task.id );
		edit.setAttribute( 'aria-label', window.STM_Data.editLabel );
		edit.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>';

		var del = document.createElement( 'button' );
		del.type = 'button';
		del.className = 'stm-card__delete';
		del.setAttribute( 'draggable', 'false' );
		del.setAttribute( 'data-task-id', task.id );
		del.setAttribute( 'aria-label', window.STM_Data.deleteLabel );
		del.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path><path d="M10 11v6M14 11v6"></path></svg>';

		actions.appendChild( edit );
		actions.appendChild( del );

		card.appendChild( body );
		card.appendChild( actions );

		return card;
	}

	/**
	 * Applies updated task data to an existing card, moving it to another
	 * column when the status changed.
	 *
	 * @param {HTMLElement} card Card element.
	 * @param {Object}      task Updated task data.
	 */
	function updateCardDom( card, task ) {
		var body  = card.querySelector( '.stm-card__body' );
		var title = card.querySelector( '.stm-card__title' );
		var desc  = card.querySelector( '.stm-card__desc' );

		title.textContent = task.title;

		if ( task.description && '' !== task.description.trim() ) {
			if ( ! desc ) {
				desc = document.createElement( 'p' );
				desc.className = 'stm-card__desc';
				body.appendChild( desc );
			}
			desc.textContent = task.description;
		} else if ( desc ) {
			desc.parentNode.removeChild( desc );
		}

		if ( task.status !== card.getAttribute( 'data-status' ) ) {
			var target = board.querySelector( '.stm-column[data-status="' + task.status + '"]' );

			if ( target ) {
				var list  = target.querySelector( '.stm-column__list' );
				var empty = list.querySelector( '.stm-column__empty' );
				if ( empty ) {
					empty.parentNode.removeChild( empty );
				}
				list.insertBefore( card, list.firstChild );
			}

			card.setAttribute( 'data-status', task.status );
			refreshCounts();
		}
	}

	var modal      = document.getElementById( 'stm-modal' );
	var form       = document.getElementById( 'stm-create-form' );
	var modalTitle = document.getElementById( 'stm-modal-title' );
	var modalSubmit = document.getElementById( 'stm-modal-submit' );
	var editingId  = null;

	function openModal() {
		if ( ! modal ) {
			return;
		}
		modal.hidden = false;
		var first = modal.querySelector( '#stm-modal-title-input' );
		if ( first ) {
			first.focus();
		}
	}

	function closeModal() {
		if ( ! modal ) {
			return;
		}
		modal.hidden = true;
		editingId = null;
		if ( form ) {
			form.reset();
		}
	}

	var newBtn = document.getElementById( 'stm-new-task' );

	if ( newBtn ) {
		newBtn.addEventListener( 'click', function () {
			editingId = null;
			if ( form ) {
				form.reset();
			}
			if ( modalTitle ) {
				modalTitle.textContent = window.STM_Data.titleCreate;
			}
			if ( modalSubmit ) {
				modalSubmit.textContent = window.STM_Data.submitCreate;
			}
			openModal();
		} );
	}

	// Open the modal prefilled for editing.
	board.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest( '.stm-card__edit' );

		if ( ! btn || ! form ) {
			return;
		}

		event.preventDefault();

		var card = btn.closest( '.stm-card' );
		var desc = card.querySelector( '.stm-card__desc' );

		editingId = card.getAttribute( 'data-task-id' );
		form.elements.title.value = card.querySelector( '.stm-card__title' ).textContent;
		form.elements.description.value = desc ? desc.textContent : '';
		form.elements.status.value = card.getAttribute( 'data-status' );

		if ( modalTitle ) {
			modalTitle.textContent = window.STM_Data.titleEdit;
		}
		if ( modalSubmit ) {
			modalSubmit.textContent = window.STM_Data.submitEdit;
		}
		openModal();
	} );

	if ( modal ) {
		modal.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-stm-close]' ) ) {
				closeModal();
			}
		} );
	}

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && modal && ! modal.hidden ) {
			closeModal();
		}
	} );

	if ( form ) {
		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			var submitBtn = form.querySelector( 'button[type="submit"]' );
			var isEdit    = null !== editingId;
			var errorMsg  = isEdit ? window.STM_Data.updateError : window.STM_Data.createError;
			var body      = new URLSearchParams();

			body.append( 'action', isEdit ? window.STM_Data.updateAction : window.STM_Data.createAction );
			body.append( 'nonce', window.STM_Data.nonce );
			body.append( 'title', form.elements.title.value );
			body.append( 'description', form.elements.description.value );
			body.append( 'status', form.elements.status.value );

			if ( isEdit ) {
				body.append( 'task_id', editingId );
			}

			if ( submitBtn ) {
				submitBtn.disabled = true;
			}

			fetch( window.STM_Data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString()
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}

					if ( ! result || ! result.success ) {
						toast( errorMsg, 'error' );
						return;
					}

					if ( isEdit ) {
						var card = board.querySelector( '.stm-card[data-task-id="' + result.data.id + '"]' );
						if ( card ) {
							updateCardDom( card, result.data );
						}
						closeModal();
						toast( window.STM_Data.updated, 'success' );
						return;
					}

					var column = board.querySelector( '.stm-column[data-status="' + result.data.status + '"]' );

					if ( column ) {
						var list  = column.querySelector( '.stm-column__list' );
						var empty = list.querySelector( '.stm-column__empty' );
						if ( empty ) {
							empty.parentNode.removeChild( empty );
						}
						list.insertBefore( buildCard( result.data ), list.firstChild );
						refreshCounts();
					}

					closeModal();
					toast( window.STM_Data.created, 'success' );
				} )
				.catch( function () {
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}
					toast( errorMsg, 'error' );
				} );
		} );
	}

	// Flash toast after a redirect (e.g. "Task created successfully.").
	if ( window.STM_Data.flash ) {
		toast( window.STM_Data.flash, 'success' );

		if ( window.history && window.history.replaceState ) {
			var cleaned = new URL( window.location.href );
			cleaned.searchParams.delete( 'stm_created' );
			window.history.replaceState( {}, '', cleaned.toString() );
		}
	}
} )();
