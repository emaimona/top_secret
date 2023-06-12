
const search_input = document.getElementById('search_input')
const title = document.getElementById('title')
const artist = document.getElementById('artist')
const genres = document.getElementById('genres')
const year_interval = document.getElementById('year_interval')
const length_interval = document.getElementById('length_interval')


const track_list = document.getElementById('track_list')


function getTrackHtml(title, artist, id) {
    return '<a href="trackdetail.php?id=' + id + '" class="list-group-item list-group-item-action py-3 lh-sm"> \
                <div class="d-flex w-100 align-items-center justify-content-between"> \
                    <strong class="mb-1">'+ title + '</strong> \
                    <small class="text-body-secondary">'+ artist+'</small> \
                </div> \
            </a>'
}

function getUrl() {
    let url = 'filtertracks.php?p=' + p + '&pid=' + pid + '&search=' + search_input.value
    if (title.checked) 
        url += '&title=' + true
    if (artist.checked)
        url += '&artist=' + true
    if (genres.checked)
        url += '&genres=' + true
    if (year_interval.checked)
        url += '&year=' + true
    if (length_interval.checked)
        url += '&length=' + true
    return url
}

async function refresh() {
    let url = getUrl()

    let resp = await fetch(url)
    let data = await resp.json()

    track_list.innerHTML = ''
    for (const track in data) {
        track_list.innerHTML += getTrackHtml(data[track].title, data[track].artist, data[track].id)
    }
}

refresh()


search_input.addEventListener('input', refresh)
title.addEventListener('change', refresh)
artist.addEventListener('change', refresh)
genres.addEventListener('change', refresh)
year_interval.addEventListener('change', refresh)
length_interval.addEventListener('change', refresh)


// <?php foreach($tracksToShow as $track) : ?>
// <a href="trackdetail.php?id=<?= $track['id'] ?>" class="list-group-item list-group-item-action py-3 lh-sm">
//     <div class="d-flex w-100 align-items-center justify-content-between">
//         <strong class="mb-1"><?= $track['title'] ?></strong>
//         <small class="text-body-secondary"><?= $track['artist'] ?></small>
//     </div>
//     <!-- <div class="col-10 mb-1 small"> tracks</div> -->
// </a>
// <?php endforeach; ?>