// JavaScript Document

(function($)
{
	function storeAjaxUrl(phase)
	{
		var base = (typeof $BaseURL !== 'undefined' && $BaseURL) ? $BaseURL : '';
		return base + '/ajax.php?phase=' + phase;
	}

	function storeToggleEmptyState(showEmpty)
	{
		var empty = $('#store-empty-state');
		if (empty.length < 1)
		{
			return;
		}
		if (showEmpty)
		{
			empty.show();
			$('#store-item-container').hide();
		}
		else
		{
			empty.hide();
			$('#store-item-container').show();
		}
	}

	function storeContainer()
	{
		return $('#store-item-container');
	}

	function storeDataAttr(element, key)
	{
		var el = $(element);
		var value = el.attr('data-' + key);
		if (typeof value === 'undefined' || value === null || value === '')
		{
			return undefined;
		}
		return value;
	}

	function storeEnsureReady()
	{
		var $store = storeContainer();
		if ($store.length < 1)
		{
			return null;
		}
		if (typeof $store.data('WarcryStore') === 'undefined')
		{
			$store.WarcryStore({});
		}
		return $store;
	}

	function storeReadItemData(trigger)
	{
		var item = $(trigger).closest('li.store-clickable-item');
		if (item.length < 1)
		{
			return null;
		}
		return {
			itemId: storeDataAttr(item, 'item-id'),
			entry: storeDataAttr(item, 'entry'),
			name: storeDataAttr(item, 'name'),
			storeItem: storeDataAttr(item, 'order'),
			icon: storeDataAttr(item, 'icon'),
			quality: storeDataAttr(item, 'quality')
		};
	}

	function storeItemRow(storeItem)
	{
		var row = $('#store-item-' + storeItem);
		if (row.length < 1)
		{
			row = $('li.store-clickable-item[data-order="' + storeItem + '"]');
		}
		return row;
	}

	function storeLoadingBarState(state)
	{
		var loader = $('#store_loading');
		if (loader.length && typeof loader.LoadingBar === 'function')
		{
			loader.LoadingBar(state);
		}
	}

	function storeBindCartHandlers()
	{
		if (storeBindCartHandlers.bound)
		{
			return;
		}
		storeBindCartHandlers.bound = true;

		$(document).off('click.warcryStoreCart', '#store-item-container .store-add-to-cart')
			.on('click.warcryStoreCart', '#store-item-container .store-add-to-cart', function(ev)
			{
				ev.preventDefault();
				ev.stopPropagation();

				var $store = storeEnsureReady();
				if (!$store)
				{
					return false;
				}

				var data = storeReadItemData(this);
				if (!data)
				{
					return false;
				}

				$store.WarcryStore('shoppingCart').add(data);
				return false;
			});

		$(document).off('click.warcryStoreBox', '#store-item-container li.store-clickable-item .item-cont, #store-item-container li.store-clickable-item .wc-store-item__card')
			.on('click.warcryStoreBox', '#store-item-container li.store-clickable-item .item-cont, #store-item-container li.store-clickable-item .wc-store-item__card', function(ev)
			{
				if ($(ev.target).closest('.store-add-to-cart, .item-price-coins, .wc-store-item__price').length)
				{
					return;
				}
				$(this).closest('li.store-clickable-item').find('.store-add-to-cart:first').trigger('click');
				return false;
			});
	}
	storeBindCartHandlers.bound = false;

	var methods =
	{
		defaults :
		{
			currentPage: 0,
			totalPages: 0,
			perPage: 12,
			totalRecords: 0,
			realm: 1,
			source: 'old',
			legacy: false,
			paginationOf: 'of',
			filter: 
			{
				search: '',
				quality: '-1',
				category: '0',
			},
			isLoading: false,
			cartItems: new Array(),
			cartLastItemId: 0,
			cartTotalAmount: 
			{
				silver: 0,
				gold: 0,
			},
			alertBox : 
			{
				isLoaded: false,
			},
		},

		init : function(options)
		{
			var $this = $(this);
			
			//if we have the element
			if ($this.length < 1)
			{
				return;
			}
			
			//If the init hasent been called yet
			if (typeof $this.data('WarcryStore') == 'undefined')
			{
				$this.data('WarcryStore', {config: null});

				//merge the defaults with the passed config
				$this.data('WarcryStore').config = $.extend({}, methods.defaults, options);
			}
			else
			{
				//merge the old config with the passed one
				$this.data('WarcryStore').config = $.extend({}, $this.data('WarcryStore').config, options);
			}
		
			var config = $this.data('WarcryStore').config;
			
			//setup the config
			if (typeof options.currentPage != 'undefined')
			{			
			  	config.currentPage = options.currentPage;
			}
			if (typeof options.totalPages != 'undefined')
			{			
			  	config.totalPages = options.totalPages;
			}
			if (typeof options.perPage != 'undefined')
			{			
			  	config.perPage = options.perPage;	
			}
			if (typeof options.totalRecords != 'undefined')
			{			
			  	config.totalRecords = options.totalRecords;
			}
			if (typeof options.filter != 'undefined')
			{
				config.filter = options.filter;
			}
			if (typeof options.realm != 'undefined')
			{			
			  	config.realm = options.realm;
			}
			if (typeof options.source != 'undefined')
			{			
			  	config.source = options.source;
			}
			if (typeof options.legacy != 'undefined')
			{
				config.legacy = options.legacy;
			}
			if (typeof options.paginationOf != 'undefined')
			{
				config.paginationOf = options.paginationOf;
			}
			
			//first page
			$('#pagination-nav-first > a').on('click', function()
			{
				$this.WarcryStore('loadPage', 'first');
				return false;
			});
			
			//prev page
			$('#pagination-nav-prev > a').on('click', function()
			{
				$this.WarcryStore('loadPage', 'prev');
				return false;
			});
								
			//next page
			$('#pagination-nav-next > a').on('click', function()
			{
				$this.WarcryStore('loadPage', 'next');
				return false;
			});
			
			//last page
			$('#pagination-nav-last > a').on('click', function()
			{
				$this.WarcryStore('loadPage', 'last');
				return false;
			});
			
			$('#store-empty-cart-btn').on('click', function()
			{
				$this.WarcryStore('shoppingCart').empty();
				return false;
			});

			storeBindCartHandlers();
			
			function storeReadFilters()
			{
				var $quality = '-1';
				var $category = '0';
				var qSel = $('#store-quality-select').find('option:selected');
				if (qSel.length > 0)
				{
					$quality = qSel.val();
				}
				var cSel = $('#store-category-select').find('option:selected');
				if (cSel.length > 0)
				{
					$category = cSel.val();
				}
				return {
					search: $('#store-search-input').val(),
					quality: $quality,
					category: $category
				};
			}

			function storeUpdateFiltersFooter()
			{
				var filter = storeReadFilters();
				var active = (filter.search && filter.search.length > 0)
					|| filter.quality !== '-1'
					|| filter.category !== '0';
				var $footer = $('#store-filters-footer');
				if ($footer.length)
				{
					if (active)
					{
						$footer.removeAttr('hidden');
					}
					else
					{
						$footer.attr('hidden', 'hidden');
					}
				}
			}

			//bind the on submit event for the search
			$('#store-search-form').on('submit', function()
			{
				$this.WarcryStore('applyFilter', storeReadFilters());
				storeUpdateFiltersFooter();
				return false;
			});

			$('#store-category-select, #store-quality-select').on('change', function()
			{
				$this.WarcryStore('applyFilter', storeReadFilters());
				storeUpdateFiltersFooter();
			});

			$('#store-filters-clear').on('click', function(ev)
			{
				ev.preventDefault();
				$('#store-search-input').val('');
				$('#store-quality-select').val('-1');
				$('#store-category-select').val('0');
				$this.WarcryStore('applyFilter', storeReadFilters());
				storeUpdateFiltersFooter();
			});

			storeUpdateFiltersFooter();
			
			//bind the on submit event for the completion form
			$('#store-complete-form').on('submit', function()
			{
				if (config.cartItems.length == 0)
				{
					//no items, fail
					$.fn.WarcryAlertBox('open', '<p>You did not select any items.</p>');
					return false;
				}
				
				//check for characters
				if ($(this).find('select[name="character"]').length == 0)
				{
					//no characters, fail
					$.fn.WarcryAlertBox('open', '<p>Unable to proceed, you dont have any characters.</p>');
					return false;
				}
				else
				{
					var select = $(this).find('select[name="character"]');
					var selectedVal = $.trim(select.val() || '');
					if (selectedVal === '' || select.prop('disabled'))
					{
						$.fn.WarcryAlertBox('open', '<p>Unable to proceed, please select a character.</p>');
						return false;
					}
				}
				
				//check if the server is online... Im gonna do that in verifyPayment		
				$this.WarcryStore('verifyAmount');
				
				return false;
			});

		},

		changeConfig : function(options)
		{
			var config = $(this).data('WarcryStore').config;
			
			//setup the config
			if (typeof options.currentPage != 'undefined')
			{			
			  	config.currentPage = options.currentPage;
			}
			if (typeof options.totalPages != 'undefined')
			{			
			  	config.totalPages = options.totalPages;
			}
			if (typeof options.perPage != 'undefined')
			{			
			  	config.perPage = options.perPage;	
			}
			if (typeof options.totalRecords != 'undefined')
			{			
			  	config.totalRecords = options.totalRecords;
			}
			if (typeof options.filter != 'undefined')
			{
				config.filter = options.filter;
			}
			if (typeof options.realm != 'undefined')
			{			
			  	config.realm = options.realm;
			}
			if (typeof options.source != 'undefined')
			{			
			  	config.source = options.source;
			}
			if (typeof options.legacy != 'undefined')
			{
				config.legacy = options.legacy;
			}
			if (typeof options.paginationOf != 'undefined')
			{
				config.paginationOf = options.paginationOf;
			}
		},
		
		startLoading : function()
		{
			var loader = $('#store_loading');
			var hasBar = loader.length && typeof loader.LoadingBar === 'function';

			var showLoader = function()
			{
				if (hasBar)
				{
					loader.LoadingBar('restart');
					loader.LoadingBar('state1');
					loader.fadeIn('slow', function()
					{
						WarcryQueue('STORE').goNext();
					});
				}
				else
				{
					loader.show();
					WarcryQueue('STORE').goNext();
				}
			};

			if ($('#store-item-container').css('display') == 'block')
			{
				$('#store-item-container').fadeOut('fast', showLoader);
			}
			else
			{
				showLoader();
			}
		},
		
		applyFilter : function(filter)
		{
			var $this = $(this);
			var $config = $this.data('WarcryStore').config;
			var $filter = filter;
						
			//start the loading
			$this.WarcryStore('startLoading');
			
			//queue the Filter info ajax
			WarcryQueue('STORE').add(function()
			{
				//prepare the ajax error handlers
				$.ajaxSetup({
					error:function(x,e)
					{
						if(x.status==408)
						{
							$this.WarcryStore('applyFilter', $filter);
						}
						else
						{
							console.log('Ajax error: ' + x.status);
						}
					},
					dataType: "xml",
				});
				
				//get the page data	
				$.get(
					storeAjaxUrl(3),
					{
						perPage: $config.perPage,
						search: $filter.search,
						quality: $filter.quality,
						category: $filter.category,
					},
					function(data)
					{
						var $totalPages = $(data).find('totalPages').text();
						var $totalRecords = $(data).find('totalRecords').text();
						
						//reset the whole thing
						$('#store-item-container').WarcryStore('changeConfig',
						{
							currentPage: 1, 
							totalPages: $totalPages, 
							totalRecords: $totalRecords, 
							filter: 
							{
								search: $filter.search, 
								quality: $filter.quality,
								category: $filter.category
							}
						});
						
						//continue the queue
						WarcryQueue('STORE').goNext();
					}
				);
			});
			
			//queue the Page load
			WarcryQueue('STORE').add(function()
			{
				$this.WarcryStore('loadPage', 'first');
			});
			
			//run the queue
			WarcryQueue('STORE').goNext();
		},
		
		loadPage : function(page)
		{
			var $config = $(this).data('WarcryStore').config;
			var $this = $(this);
						
			//break the script if already loading
			if ($config.isLoading)
			{
				return false;
			}
						
			//define that we are now starting to load
			$config.isLoading = true;
			
			//convert page string to number
			if (page == 'first')
			{
				page = 1;
			}
			else if (page == 'prev')
			{
				page = $config.currentPage - 1;
			}
			else if (page == 'next')
			{
				page = $config.currentPage + 1;
			}
			else if (page == 'last')
			{
				page = $config.totalPages;
			}
			var $page = page;
			
			WarcryQueue('STORE').add(function()
			{
				//start the loading
				$this.WarcryStore('startLoading');
			});
			
			//prepare the ajax error handlers
			$.ajaxSetup({
				error:function(x,e)
				{
					if(x.status==408)
					{
						$this.WarcryStore('loadPage', $page);
					}
					else
					{
						$config.isLoading = false;
					}
				},
				dataType: "xml",
			});
			
			WarcryQueue('STORE').add(function()
			{
				//get the page data	
				$.get(
					storeAjaxUrl(2),
					{
						page: $page,
						perPage: $config.perPage,
						search: $config.filter.search,
						quality: $config.filter.quality,
						category: $config.filter.category,
						legacy: $config.legacy ? 1 : 0,
					},
					function(data)
					{
						var list = $(data).find('itemlist');
						var count = list.attr('count');
						
						//null the HTML
						$this.html('');
	
						//check the count
						if (parseInt(count) == 0)
						{
							$this.html('');
							storeToggleEmptyState(true);
						}
						else
						{
							storeToggleEmptyState(false);
							//loop the items
							list.find('item').each(function(i, e)
							{
								var itemId = $(e).attr('id');
								var entry = $(e).find('entry').text();
								var order = $(e).find('order').text();
								var html = $(e).find('html').text();
								
								//append the HTML
								$this.append(html);
														
								//queue the load of the current item
								WarcryQueue('STORE').add(function()
								{
									$('#store-item-container').WarcryStore('loadItem', { itemId: itemId, entry: entry, order: order, source: $config.source, pageItems: count });
								});	
							});
						}
						
						//queue the loading hide
						WarcryQueue('STORE').add(function()
						{
							var hideLoader = function()
							{
								if (parseInt(count) > 0)
								{
									$('#store-item-container').fadeIn('slow');
								}
								$config.isLoading = false;
							};

							if ($('#store_loading').length && typeof $('#store_loading').LoadingBar === 'function' && $('#store_loading').is(':visible'))
							{
								$('#store_loading').fadeOut('slow', hideLoader);
							}
							else
							{
								$('#store_loading').hide();
								hideLoader();
							}
						});
						
						//run the queue
						WarcryQueue('STORE').goNext();
						
						//update the pagination navs
						$('#store-item-container').WarcryStore('updatePagination', { page: $page, count: count });
						
						//update the current page
						$config.currentPage = $page;
					}
				);
			});
			
			//run the queue
			WarcryQueue('STORE').goNext();
		},
		
		updatePagination : function(options)
		{
			var $config = $(this).data('WarcryStore').config;
			
			var page = options.page;
			var count = options.count;
			var cont = $('#store-pagination');
			var firstBtn = $('#pagination-nav-first', cont);
			var prevBtn = $('#pagination-nav-prev', cont);
			var nextBtn = $('#pagination-nav-next', cont);
			var lastBtn = $('#pagination-nav-last', cont);
			var info = $('#pages', cont);
			var offset = (parseInt(page, 10) - 1) * parseInt($config.perPage, 10);
			var pageCount = parseInt(count, 10);
			var totalRecords = parseInt($config.totalRecords, 10);
			var rangeStart = totalRecords > 0 ? offset + 1 : 0;
			var rangeEnd = totalRecords > 0 ? Math.min(offset + pageCount, totalRecords) : 0;
			
			//if it's not the first load
			if ($('#store-pagination').css('display') != 'none')
			{
				//queue the fadeOut func
				WarcryQueue('STORE_NAVS').add(function()
				{
					$('#store-pagination').fadeOut('fast', function()
					{
						//continue the queue
						WarcryQueue('STORE_NAVS').goNext();
					});
				});
			}
			
			//queue the nav buttons handler
			WarcryQueue('STORE_NAVS').add(function()
			{
				//define defaults
				var leftSep = false;
				var rightSep = false;
			
				//hide first page BTN if need to
				if (parseInt(page) < 3)
				{
					firstBtn.css('display', 'none');
				}
				else
				{
					firstBtn.css('display', 'inline-block');
					leftSep = true;
				}
			
				//hide prev page BTN if need to
				if (parseInt(page) == 1)
				{
					prevBtn.css('display', 'none');
				}
				else
				{
					prevBtn.css('display', 'inline-block');
					leftSep = true;
				}
				
				//hide next page BTN if need to
				if (parseInt(page) == $config.totalPages)
				{
					nextBtn.css('display', 'none');
				}
				else
				{
					nextBtn.css('display', 'inline-block');
					rightSep = true;
				}
				
				//hide last page BTN if need to
				if (parseInt(page) == $config.totalPages || (parseInt(page) + 1) == $config.totalPages)
				{
					lastBtn.css('display', 'none');
				}
				else
				{
					lastBtn.css('display', 'inline-block');
					rightSep = true;
				}
				
				//update the info pane
				info.empty();
					if (leftSep) { $('<p>').html('|&nbsp;&nbsp;').appendTo(info); }
					info.append(document.createTextNode(rangeStart + '-' + rangeEnd + ' ' + ($config.paginationOf || 'of') + ' ' + totalRecords));
					if (rightSep) { $('<p>').html('&nbsp;&nbsp;|').appendTo(info); }
				
				//continue the queue
				WarcryQueue('STORE_NAVS').goNext();
			});

			//queue the fadeIn func
			WarcryQueue('STORE_NAVS').add(function()
			{
				$('#store-pagination').fadeIn('slow', function()
				{
					//continue the queue
					WarcryQueue('STORE_NAVS').goNext();
				});				
			});
			
			//run the queue
			WarcryQueue('STORE_NAVS').goNext();
		},
			
		loadItem : function(options)
		{
			var $this = $(this);
			var $itemId = options.itemId;
			var $entry = options.entry;
			var $storeItem = options.order;
			var $lastRecord = options.pageItems;
			
			//handle undefiend source
			if (typeof options.source == 'undefined')
			{
				options.source = 'old';
			}			

			var $source = options.source;
				
			//prepare the ajax error handlers
			$.ajaxSetup({
				error:function(x,e)
				{
					if(x.status==408)
					{
						$this.WarcryStore('loadItem', $entry, $storeItem);
					}
					else if (x.status==200)
					{
						console.log('Parser Error.');
						//run the queue
						WarcryQueue('STORE').goNext();
					}
				},
				dataType: "json",
			});
					
			$.get(
				storeAjaxUrl(1),
				{
					entry: $entry,
					source: 'old',
				},
				function(data)
				{
					var name = data.name;
					var quality = data.quality_str;
					var icon = data.icon;
					var subclass = data.subclass_str;
					var inventorySlot = data.InventoryType_str;
					
					var element = $('#store-item-' + $storeItem);
							
					//define that we dont have bonding as default
					var bonding = false;
					if (data.bonding_str != '')
					{
						if (data.bonding_str.indexOf('<br />') > -1)
						{
							data.bonding_str = data.bonding_str.replace('<br />', '');
						}
							
						bonding = data.bonding_str;
					}
								
					//compile the Item Info string
					var itemInfo = '';
					
					//add bonding
					if (bonding !== false)
					{
						itemInfo += bonding;
					}
		
					//add the item type string
					if (inventorySlot != '')
					{
						if (bonding !== false)
						{
							itemInfo += '&nbsp;&nbsp;|&nbsp;&nbsp;';
						}
						
						itemInfo += inventorySlot;
					}
		
					//add the item subclass string
					if (subclass != '')
					{
						if (itemInfo != '')
						{
							itemInfo += '&nbsp;&nbsp;|&nbsp;&nbsp;';
						}
						
						itemInfo += subclass;
					}
								
					//set the icon border color (legacy layout)
					element.children('div#item-cont').addClass(quality.toLowerCase());
					//set the icon
					var iconUrl = 'url(https://wow.zamimg.com/images/wow/icons/large/' + icon.toLowerCase() + '.jpg)';
					element.find('.wc-store-item__icon-link, .item-ico a').first().css({
						'background-image': iconUrl,
						'background-size': 'cover',
						'background-position': 'center',
						'background-repeat': 'no-repeat'
					});
					//set the name
					$('.item-info p', element).html(name);
					//set the item info without overlaying the item name
					$('.item-info span#info', element).html(itemInfo);
					
					var $name = name;
					var $icon = icon.toLowerCase();
					var qualityKey = 'q' + parseInt(data.quality, 10);
					if (isNaN(parseInt(data.quality, 10)))
					{
						qualityKey = quality.toLowerCase();
					}

					//Keep data attributes fresh for the direct add-to-cart handler bound in init.
					element.attr('data-name', $name);
					element.attr('data-icon', $icon);
					element.attr('data-quality', qualityKey);
					element.find('.item-ico').removeClass('q0 q1 q2 q3 q4 q5 q7 poor common uncommon rare epic legendary artifact heirloom').addClass(qualityKey);
					element.attr('data-item-id', $itemId);
					element.attr('data-entry', $entry);
					element.attr('data-order', $storeItem);
					element.find('#item-cont').css('cursor', 'pointer');
					
					//handle the loading animation
					if (typeof $lastRecord != 'undefined' && $storeItem == $lastRecord)
					{
						storeLoadingBarState('state4');
					}
					else if ($storeItem == 2)
					{
						storeLoadingBarState('state2');
					}
					else if ($storeItem == 4)
					{
						storeLoadingBarState('state3');
					}
					else if ($storeItem == 6)
					{
						storeLoadingBarState('state4');
					}
					
					//run the queue
					WarcryQueue('STORE').goNext();
				}
			);		
		},
		
		shoppingCart : function()
		{
			var $this = $(this);
			var state = $this.data('WarcryStore');
			if (!state || !state.config)
			{
				return {
					add: function() {},
					remove: function() {},
					empty: function() {},
					selectCurreny: function() {},
					updateTotal: function() {}
				};
			}
			var $config = state.config;
			var items = $config.cartItems;
			var cartElement = $('#store-shopping-cart');
			var $totalAmount = $config.cartTotalAmount;
			
			var add = function(data)
			{
				var $itemId = data.itemId;
				var $entry = data.entry;
				var $name = data.name;
				var $storeItem = data.storeItem;
				var $icon = data.icon;
				var $quality = data.quality;
				
				if (!$storeItem || !$entry || !$name)
				{
					return false;
				}
				
				//set default prices
				data.gold = 0;
				data.silver = 0;
														
				cartElement.find('.wc-store-cart__empty').remove();
				if (items.length == 0)
				{
					$('#store-empty-cart-btn').fadeIn('slow');
				}
				
				var $cartItemId = $config.cartLastItemId + 1;
				var row = storeItemRow($storeItem);
				var $silver = row.find('#store-price-silver');
				var $gold = row.find('#store-price-gold');
				
				var $silverHTML = '';
				var $goldHTML = '';

				//check if the item is purchasable with silver
				if ($silver.length > 0)
				{
					data.silver = parseInt($silver.html());
					$silverHTML = '<a href="#">'+ $silver.html() +'</a>';
				}
				else
				{
					$silverHTML = '<span class="disabled">X</span>';
				}

				//check if the item is purchasable with gold
				if ($gold.length > 0)
				{
					data.gold = parseInt($gold.html());
					$goldHTML = '<a href="#">'+ $gold.html() +'</a>';
				}
				else
				{
					$goldHTML = '<span class="disabled">X</span>';
				}
								
				//append the new item HTML
				var $cartRow = $(
					'<div class="wc-store-cart-item" id="cart-item-'+ $cartItemId +'">' +
						'<div class="wc-store-cart-item__icon sitem-icon '+ $quality +'"><a href="#" rel="item='+ $entry +'"><span style="background-image:url(\'https://wow.zamimg.com/images/wow/icons/large/'+ $icon +'.jpg\')"></span></a></div>' +
						'<div class="wc-store-cart-item__name sitem-name">'+ $name +'</div>' +
						'<div class="wc-store-cart-item__price sitem-s-coins">'+ $silverHTML +'</div>' +
						'<div class="wc-store-cart-item__price sitem-g-coins">'+ $goldHTML +'</div>' +
						'<div class="wc-store-cart-item__remove remove"><a href="#" aria-label="Remove">×</a></div>' +
					'</div>');
				cartElement.append($cartRow);
								
				//bind the coins handlers
				if ($silver.length > 0)
				{
					$('.sitem-s-coins > a', '#cart-item-'+ $cartItemId).on('click', function()
					{
						$this.WarcryStore('shoppingCart').selectCurreny($cartItemId, 'silver');
						return false;
					});
				}
				if ($gold.length > 0)
				{
					$('.sitem-g-coins > a', '#cart-item-'+ $cartItemId).on('click', function()
					{
						$this.WarcryStore('shoppingCart').selectCurreny($cartItemId, 'gold');
						return false;
					});
				}
				
				//select the default currency
				if ($gold.length > 0)
				{
					data.selectedCurrency = 'gold';
					$this.WarcryStore('shoppingCart').selectCurreny($cartItemId, 'gold');
				}
				else
				{
					data.selectedCurrency = 'silver';
					$this.WarcryStore('shoppingCart').selectCurreny($cartItemId, 'silver');
				}
				
				//bind the remove handler
				$('#cart-item-'+ $cartItemId +' > .remove > a').on('click', function()
				{
					$this.WarcryStore('shoppingCart').remove($cartItemId);		
					return false;
				});

				//add the item to the array
				items.push([$cartItemId, data]);
				
				//update the total amount
				$this.WarcryStore('shoppingCart').updateTotal();
				
				//fade in without breaking the grid layout
				$cartRow.css('opacity', 0).animate({opacity: 1}, 400);
				
				//update the last item id in the cart
				$config.cartLastItemId = $cartItemId;
			};
			
			var remove = function(cartItemId)
			{
				var $cartItemId = cartItemId;				
				var $toBeRemoved = false;
				
				$.each(items, function(index, value)
				{
					//find the item we want to remove
					if (parseInt(value[0]) == parseInt($cartItemId))
					{
						//define the item to be removed
						$toBeRemoved = index;
					}					
				});
								
				//remove the item from the array
				if ($toBeRemoved !== false)
				{
					items.splice($toBeRemoved, 1);
					
					//remove the HTML for the item
					$('#cart-item-' + $cartItemId).fadeOut('fast', function()
					{
						$(this).detach();
						
						//check if there are no more items in the cart
						if (items.length == 0)
						{
							cartElement.html(
								'<div class="wc-store-cart__empty">' +
									'<span class="wc-store-cart__empty-icon" aria-hidden="true">🛒</span>' +
									'<p>' + (cartElement.data('emptyText') || 'The cart is empty.') + '</p>' +
								'</div>'
							);
							$('#store-empty-cart-btn').fadeOut('slow');
						}
					});
					
					//update the total amount
					$this.WarcryStore('shoppingCart').updateTotal();
				}				
			};
			
			var empty = function()
			{
				//check if there are any items at all
				if (items.length == 0)
				{
					return false;
				}
				
				//null the items
				$config.cartItems = [];
				
				//null the last item id
				$config.cartLastItemId = 0;

				//fadeOut the Empty Cart button
				$('#store-empty-cart-btn').fadeOut('slow');
				
				//fadeOut the items
				$('.wc-store-cart-item', cartElement).fadeOut('slow', function()
				{
					cartElement.html(
						'<div class="wc-store-cart__empty">' +
							'<span class="wc-store-cart__empty-icon" aria-hidden="true">🛒</span>' +
							'<p>' + (cartElement.data('emptyText') || 'The cart is empty.') + '</p>' +
						'</div>'
					);
				});

				//update the total amount
				$this.WarcryStore('shoppingCart').updateTotal();
			};
			
			var selectCurreny = function(cartItemId, currency)
			{
				var $cartItemId = cartItemId;	
				var $currency = currency;
				
				//update the selectedCurrency value
				$.each(items, function(index, value)
				{
					//find the item we want to change currency
					if (parseInt(value[0]) == parseInt($cartItemId))
					{
						value[1].selectedCurrency = $currency;
					}					
				});
				
				//remove the previusly selected currency class active
				if ($('.sitem-g-coins > a', '#cart-item-' + $cartItemId).length > 0)
				{
					$('.sitem-g-coins > a', '#cart-item-' + $cartItemId).removeClass('active');
				}
				if ($('.sitem-s-coins > a', '#cart-item-' + $cartItemId).length > 0)
				{
					$('.sitem-s-coins > a', '#cart-item-' + $cartItemId).removeClass('active');
				}
				
				//add the class active to the newly selected currency
				if (currency == 'gold')
				{
					$('.sitem-g-coins > a', '#cart-item-' + $cartItemId).addClass('active');
				}
				else
				{
					$('.sitem-s-coins > a', '#cart-item-' + $cartItemId).addClass('active');
				}

				//update the total amount
				$this.WarcryStore('shoppingCart').updateTotal();
			};
			
			var updateTotal = function()
			{
				var cont = $('#store-total-amount');
				var totalGold = 0;
				var totalSilver = 0;
				
				//update the total amount of the items
				$.each(items, function(index, value)
				{
					var currency = value[1].selectedCurrency;
					var priceGold = value[1].gold;
					var priceSilver = value[1].silver;
					
					//update the total amount by the selected currency
					if (currency == 'gold')
					{
						totalGold = totalGold + priceGold;
					}
					else
					{
						totalSilver = totalSilver + priceSilver;
					}
				});
				
				//update the config values
				$totalAmount.silver = totalSilver;
				$totalAmount.gold = totalGold;
				
				//update the text, if we have any price at all
				if (totalGold > 0 || totalSilver > 0)
				{
					//if we have both gold and silver
					if (totalGold > 0 && totalSilver > 0)
					{
						//display the gold
						$('#store-total-gold', cont).html(totalGold);
						//display the silver
						$('#store-total-silver', cont).html(totalSilver);
					}
					else if (totalGold > 0 && totalSilver == 0)
					{
						//display the gold
						$('#store-total-gold', cont).html(totalGold);
						//hide the silver
						$('#store-total-silver', cont).html('0');
					}
					else if (totalGold == 0 && totalSilver > 0)
					{
						//display the silver
						$('#store-total-silver', cont).html(totalSilver);
						//hide the gold
						$('#store-total-gold', cont).html('0');
					}
					
					//fadeIn the container
					cont.fadeIn('slow');
				}
				else
				{
					if (cont.css('display') != 'none')
					{
						cont.fadeOut('slow');
					}
				}
			};
			
			return {
				add: add,
				remove: remove,
				empty: empty,
				selectCurreny: selectCurreny,
				updateTotal: updateTotal,
			};
		},
		
		//this function is to simply preserv the shopping cart in case you dont have the amount, the values will be double checked by PHP
		verifyAmount : function()
		{
			var $this = $(this);
			var $config = $this.data('WarcryStore').config;
			var $amount = $config.cartTotalAmount;
			var $items = $config.cartItems;
			var $realm = $config.realm;
						
			//prepare the ajax error handlers
			$.ajaxSetup({
				error:function(x,e)
				{
					if(x.status==408)
					{
						$this.WarcryStore('verifyAmount');
					}
				},
				dataType: "html",
			});
			
			//get the results
			  $.get(
				storeAjaxUrl(4),
				{
					silver: $amount.silver,
					gold: $amount.gold,
					realm: $realm,
				},
				function(data)
				{
					if (data == 'OK')
					{
						//remove all the old elements
						$('#store-complete-form').children('input[name*=items]').each(function(index, element)
						{	
                            $(this).detach();
                        });
						
						//get the items
						$.each($items, function(index, value)
						{
							var itemId = value[1].itemId;
							var currency = value[1].selectedCurrency;
							var icon = value[1].icon;
							
							//append the inputs
							$('#store-complete-form').append('<input type="hidden" name="items['+index+']" value="'+ itemId +','+ currency +','+ icon +'" />');
						});
						
						//restore the on submit function
						$('#store-complete-form').off('submit');
						$('#store-complete-form').submit();
					}
					else
					{
						//prompt the error
						$.fn.WarcryAlertBox('open', '<p>' + data + '</p>');
					}
				}
			);
		},

		hydrateItems : function()
		{
			var $this = $(this);
			var $config = $this.data('WarcryStore').config;
			var items = $this.find('li.store-clickable-item');
			var count = items.length;

			if (count < 1)
			{
				return;
			}

			items.each(function(index)
			{
				var el = $(this);
				var order = storeDataAttr(el, 'order') || (index + 1);
				WarcryQueue('STORE').add(function()
				{
					$this.WarcryStore('loadItem', {
						itemId: storeDataAttr(el, 'item-id'),
						entry: storeDataAttr(el, 'entry'),
						order: order,
						source: $config.source,
						pageItems: count
					});
				});
			});

			WarcryQueue('STORE').goNext();
		},
	}
	
  	$.fn.WarcryStore = function(method)
  	{
  		if (methods[method])
		{
     		return methods[method].apply(this, Array.prototype.slice.call( arguments, 1 ));
    	}
		else if (typeof method === 'object' || ! method)
		{
      		return methods.init.apply(this, arguments);
    	}
		else
		{
      		$.error( 'Method ' +  method + ' does not exist on jQuery.WarcryStore');
    	}    
  	};

	$(function()
	{
		storeBindCartHandlers();
	});

})(jQuery);